<?php

namespace App\Http\Controllers;

use App\Services\GoogleSheetsService;
use Illuminate\Http\Request;
use RuntimeException;

class PeminjamanController extends Controller
{
    protected GoogleSheetsService $googleSheets;

    public function __construct(GoogleSheetsService $googleSheets)
    {
        $this->googleSheets = $googleSheets;
    }

    // =====================================
    // MENAMPILKAN DATA PEMINJAMAN
    // =====================================

    public function index()
    {
        try {
            $loansResponse = $this->googleSheets->getLoans();
            $membersResponse = $this->googleSheets->getMembers();
            $booksResponse = $this->googleSheets->getBooks();

            $loans = $loansResponse['data'] ?? [];
            $members = $membersResponse['data'] ?? [];
            $books = $booksResponse['data'] ?? [];

            // Daftar anggota aktif.
            $activeMembers = array_values(array_filter(
                $members,
                function ($member) {
                    return strtolower(trim($member['status'] ?? '')) === 'aktif'
                        && !empty($member['id_anggota']);
                }
            ));

            // Daftar buku dengan stok tersedia.
            $availableBooks = array_values(array_filter(
                $books,
                function ($book) {
                    return !empty($book['id_buku'])
                        && (int) ($book['stok_tersedia'] ?? 0) > 0;
                }
            ));

            // Pemetaan ID anggota dan nama anggota.
            $memberMap = [];

            foreach ($members as $member) {
                if (!empty($member['id_anggota'])) {
                    $memberMap[$member['id_anggota']] =
                        $member['nama_anggota'] ?? '-';
                }
            }

            // Pemetaan ID buku dan judul buku.
            $bookMap = [];

            foreach ($books as $book) {
                if (!empty($book['id_buku'])) {
                    $bookMap[$book['id_buku']] =
                        $book['judul_buku'] ?? '-';
                }
            }

            // Melengkapi data peminjaman.
            foreach ($loans as &$loan) {
                $loan['nama_anggota'] =
                    $memberMap[$loan['id_anggota'] ?? ''] ?? '-';

                $loan['judul_buku'] =
                    $bookMap[$loan['id_buku'] ?? ''] ?? '-';
            }

            unset($loan);

            return view('pages.peminjaman', [
                'loans' => $loans,
                'members' => $activeMembers,
                'books' => $availableBooks,
                'error' => null,
            ]);

        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error(
                'Gagal memuat data peminjaman: ' . $e->getMessage()
            );

            return view('pages.peminjaman', [
                'loans' => [],
                'members' => [],
                'books' => [],
                'error' => 'Data peminjaman belum dapat dimuat.',
            ]);
        }
    }

    // =====================================
    // MENAMBAHKAN PEMINJAMAN
    // =====================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_anggota' => ['required', 'string'],
            'id_buku' => ['required', 'string'],
            'tanggal_pinjam' => ['required', 'date_format:Y-m-d'],
            'batas_pengembalian' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:tanggal_pinjam',
            ],
        ]);

        try {
            // Memastikan anggota masih aktif.
            $membersResponse = $this->googleSheets->getMembers();
            $members = $membersResponse['data'] ?? [];

            $member = null;

            foreach ($members as $item) {
                if (($item['id_anggota'] ?? '') === $validated['id_anggota']) {
                    $member = $item;
                    break;
                }
            }

            if (
                !$member ||
                strtolower(trim($member['status'] ?? '')) !== 'aktif'
            ) {
                throw new RuntimeException(
                    'Anggota tidak ditemukan atau statusnya tidak aktif.'
                );
            }

            // Memastikan buku tersedia.
            $booksResponse = $this->googleSheets->getBooks();
            $books = $booksResponse['data'] ?? [];

            $book = null;

            foreach ($books as $item) {
                if (($item['id_buku'] ?? '') === $validated['id_buku']) {
                    $book = $item;
                    break;
                }
            }

            if (!$book || (int) ($book['stok_tersedia'] ?? 0) < 1) {
                throw new RuntimeException(
                    'Buku tidak tersedia atau stok sudah habis.'
                );
            }

            // Menyimpan peminjaman melalui Google Apps Script.
            $this->googleSheets->addLoan($validated);

            return redirect()
                ->route('peminjaman.index')
                ->with('success', 'Peminjaman berhasil ditambahkan.');

        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error(
                'Gagal menambahkan peminjaman: ' . $e->getMessage()
            );

            return back()
                ->withInput()
                ->with('api_error', $e->getMessage());
        }
    }
}