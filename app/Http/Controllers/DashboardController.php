<?php

namespace App\Http\Controllers;

use App\Services\GoogleSheetsService;
use Carbon\Carbon;

class DashboardController extends Controller
{
    protected GoogleSheetsService $googleSheets;

    public function __construct(GoogleSheetsService $googleSheets)
    {
        $this->googleSheets = $googleSheets;
    }

    public function index()
    {
        try {
            $booksResult = $this->googleSheets->getBooks();
            $membersResult = $this->googleSheets->getMembers();
            $loansResult = $this->googleSheets->getLoans();
            $returnsResult = $this->googleSheets->getReturns();

            $books = $booksResult['data'] ?? [];
            $members = $membersResult['data'] ?? [];
            $loans = $loansResult['data'] ?? [];
            $returns = $returnsResult['data'] ?? [];

            $totalBooks = count($books);

            $totalStock = array_sum(array_map(
                fn ($book) => (int) ($book['stok_tersedia'] ?? 0),
                $books
            ));

            $activeMembers = count(array_filter(
                $members,
                fn ($member) => strtolower(trim($member['status'] ?? '')) === 'aktif'
            ));

            $returnedLoanIds = array_column($returns, 'id_peminjaman');

            $activeLoans = array_filter(
                $loans,
                fn ($loan) => !in_array(
                    $loan['id_peminjaman'] ?? '',
                    $returnedLoanIds
                )
            );

            $totalLoans = count($activeLoans);

            $categories = array_unique(array_filter(array_map(
                fn ($book) => trim($book['kategori'] ?? ''),
                $books
            )));

            $totalCategories = count($categories);

            $memberLookup = [];
            foreach ($members as $member) {
                $memberLookup[$member['id_anggota'] ?? ''] = $member;
            }

            $bookLookup = [];
            foreach ($books as $book) {
                $bookLookup[$book['id_buku'] ?? ''] = $book;
            }

            $loanLookup = [];
            foreach ($loans as $loan) {
                $loanLookup[$loan['id_peminjaman'] ?? ''] = $loan;
            }

            $activities = [];

            // Aktivitas peminjaman
            foreach ($loans as $loan) {
                $tanggal = $loan['tanggal_pinjam'] ?? null;

                if (empty($tanggal)) {
                    continue;
                }

                $member = $memberLookup[$loan['id_anggota'] ?? ''] ?? [];
                $book = $bookLookup[$loan['id_buku'] ?? ''] ?? [];

                try {
                    $waktu = Carbon::parse($tanggal)->timestamp;
                } catch (\Throwable $e) {
                    continue;
                }

                $activities[] = [
                    'jenis' => 'Peminjaman',
                    'nama_anggota' => $loan['nama_anggota']
                        ?? $member['nama_anggota']
                        ?? '-',
                    'judul_buku' => $loan['judul_buku']
                        ?? $book['judul_buku']
                        ?? '-',
                    'tanggal' => $tanggal,
                    'waktu' => $waktu,
                ];
            }

            // Aktivitas pengembalian
            foreach ($returns as $return) {
                $tanggal = $return['tanggal_pengembalian'] ?? null;

                if (empty($tanggal)) {
                    continue;
                }

                $loan = $loanLookup[$return['id_peminjaman'] ?? ''] ?? [];

                $member = $memberLookup[$loan['id_anggota'] ?? ''] ?? [];
                $book = $bookLookup[$loan['id_buku'] ?? ''] ?? [];

                try {
                    $waktu = Carbon::parse($tanggal)->timestamp;
                } catch (\Throwable $e) {
                    continue;
                }

                $activities[] = [
                    'jenis' => 'Pengembalian',
                    'nama_anggota' => $loan['nama_anggota']
                        ?? $member['nama_anggota']
                        ?? '-',
                    'judul_buku' => $loan['judul_buku']
                        ?? $book['judul_buku']
                        ?? '-',
                    'tanggal' => $tanggal,
                    'waktu' => $waktu,
                ];
            }

            // Aktivitas pendaftaran anggota baru
            foreach ($members as $member) {
                $tanggal = $member['tanggal_daftar'] ?? null;

                if (empty($tanggal)) {
                    continue;
                }

                try {
                    $waktu = Carbon::parse($tanggal)->timestamp;
                } catch (\Throwable $e) {
                    continue;
                }

                $activities[] = [
                    'jenis' => 'Anggota Baru',
                    'nama_anggota' => $member['nama_anggota'] ?? '-',
                    'judul_buku' => null,
                    'tanggal' => $tanggal,
                    'waktu' => $waktu,
                ];
            }

            // Urutkan dari tanggal dan waktu terbaru ke terlama
            usort($activities, function ($a, $b) {
                return $b['waktu'] <=> $a['waktu'];
            });

            // Tampilkan 5 aktivitas terbaru
            $activities = array_slice($activities, 0, 5);

            return view('pages.dashboard', [
                'totalBooks' => $totalBooks,
                'totalStock' => $totalStock,
                'activeMembers' => $activeMembers,
                'totalLoans' => $totalLoans,
                'totalCategories' => $totalCategories,
                'activities' => $activities,
                'error' => null,
            ]);

        } catch (\Throwable $e) {
            report($e);

            return view('pages.dashboard', [
                'totalBooks' => 0,
                'totalStock' => 0,
                'activeMembers' => 0,
                'totalLoans' => 0,
                'totalCategories' => 0,
                'activities' => [],
                'error' => 'Data dashboard belum dapat dimuat.',
            ]);
        }
    }
}