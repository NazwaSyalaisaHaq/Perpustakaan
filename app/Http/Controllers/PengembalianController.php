<?php

namespace App\Http\Controllers;

use App\Services\GoogleSheetsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class PengembalianController extends Controller
{
    protected GoogleSheetsService $googleSheets;

    public function __construct(GoogleSheetsService $googleSheets)
    {
        $this->googleSheets = $googleSheets;
    }

    /**
     * Menampilkan halaman pengembalian.
     */
    public function index()
    {
        $returns = [];
        $loans = [];
        $error = null;

        try {
            $returnsResponse = $this->googleSheets->getReturns();
            $loansResponse = $this->googleSheets->getLoans();

            $returns = $returnsResponse['data'] ?? [];
            $allLoans = $loansResponse['data'] ?? [];

            // Hanya peminjaman yang belum dikembalikan.
            $loans = array_values(array_filter(
                $allLoans,
                function ($loan) {
                    return strtolower(trim($loan['status'] ?? '')) === 'dipinjam';
                }
            ));

            // Mengambil data anggota dan buku.
            $membersResponse = $this->googleSheets->getMembers();
            $booksResponse = $this->googleSheets->getBooks();

            $members = $membersResponse['data'] ?? [];
            $books = $booksResponse['data'] ?? [];

            // Pemetaan ID anggota ke nama anggota.
            $memberMap = [];

            foreach ($members as $member) {
                $memberMap[$member['id_anggota'] ?? ''] =
                    $member['nama_anggota'] ?? '-';
            }

            // Pemetaan ID buku ke judul buku.
            $bookMap = [];

            foreach ($books as $book) {
                $bookMap[$book['id_buku'] ?? ''] =
                    $book['judul_buku'] ?? '-';
            }

            // Menambahkan nama anggota dan judul buku pada peminjaman.
            foreach ($loans as &$loan) {
                $loan['nama_anggota'] =
                    $memberMap[$loan['id_anggota'] ?? ''] ?? '-';

                $loan['judul_buku'] =
                    $bookMap[$loan['id_buku'] ?? ''] ?? '-';
            }

            unset($loan);

            // Menambahkan nama anggota dan judul buku pada riwayat pengembalian.
            $loanMap = [];

            foreach ($allLoans as $loan) {
                $loanMap[$loan['id_peminjaman'] ?? ''] = $loan;
            }

            foreach ($returns as &$return) {
                $loanData = $loanMap[$return['id_peminjaman'] ?? ''] ?? null;

                $return['nama_anggota'] = '-';
                $return['judul_buku'] = '-';

                if ($loanData) {
                    $return['nama_anggota'] =
                        $memberMap[$loanData['id_anggota'] ?? ''] ?? '-';

                    $return['judul_buku'] =
                        $bookMap[$loanData['id_buku'] ?? ''] ?? '-';
                }
            }

            unset($return);

        } catch (Throwable $e) {
            Log::error('Gagal memuat data pengembalian: ' . $e->getMessage());

            $error = 'Data pengembalian belum dapat dimuat. Silakan coba lagi.';
        }

        return view('pages.pengembalian', compact(
            'returns',
            'loans',
            'error'
        ));
    }

    /**
     * Memproses pengembalian buku.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_peminjaman' => ['required', 'string'],
            'tanggal_pengembalian' => ['required', 'date_format:Y-m-d'],
        ], [
            'id_peminjaman.required' => 'Peminjaman wajib dipilih.',
            'tanggal_pengembalian.required' => 'Tanggal pengembalian wajib diisi.',
            'tanggal_pengembalian.date_format' => 'Format tanggal tidak valid.',
        ]);

        try {
            // Memastikan peminjaman masih berstatus Dipinjam.
            $loansResponse = $this->googleSheets->getLoans();
            $loans = $loansResponse['data'] ?? [];

            $loan = collect($loans)->firstWhere(
                'id_peminjaman',
                $validated['id_peminjaman']
            );

            if (!$loan) {
                return back()
                    ->withInput()
                    ->with('error', 'Data peminjaman tidak ditemukan.');
            }

            if (strtolower(trim($loan['status'] ?? '')) !== 'dipinjam') {
                return back()
                    ->withInput()
                    ->with('error', 'Buku ini sudah dikembalikan.');
            }

            // Memproses pengembalian melalui Google Apps Script.
            $this->googleSheets->processReturn($validated);

            return redirect()
                ->route('pengembalian.index')
                ->with('success', 'Pengembalian buku berhasil diproses.');

        } catch (Throwable $e) {
            Log::error('Gagal memproses pengembalian: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Pengembalian buku gagal diproses. Silakan coba lagi.');
        }
    }
}