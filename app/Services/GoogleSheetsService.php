<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GoogleSheetsService
{
    /**
     * Mengirim permintaan ke Google Apps Script.
     */
    private function request(array $data): array
    {
        $url = config('services.google.script_url');
        $secret = config('services.google.script_secret');

        if (!$url || !$secret) {
            throw new RuntimeException(
                'Konfigurasi Google Apps Script belum lengkap.'
            );
        }

        $response = Http::timeout(20)
            ->post($url, array_merge($data, [
                'token' => $secret,
            ]));

        if (!$response->successful()) {
            throw new RuntimeException(
                'Gagal menghubungi Google Apps Script.'
            );
        }

        $result = $response->json();

        if (!is_array($result)) {
            throw new RuntimeException(
                'Respons Google Apps Script tidak valid.'
            );
        }

        if (($result['success'] ?? true) === false) {
            throw new RuntimeException(
                $result['message'] ?? 'Permintaan Google Sheets gagal.'
            );
        }

        return $result;
    }

    // =====================================
    // LOGIN DAN PROFIL ADMIN
    // =====================================

    public function getAdminByEmail(string $email): ?array
    {
        $result = $this->request([
            'action' => 'getAdmin',
            'email' => $email,
        ]);

        return $result['data'] ?? null;
    }

    /**
     * Memperbarui password administrator.
     */
    public function updateAdminPassword(
        string $idAdmin,
        string $password
    ): array {
        return $this->request([
            'action' => 'updateAdminPassword',
            'id_admin' => $idAdmin,
            'password' => $password,
        ]);
    }

    // =====================================
    // DATA BUKU
    // =====================================

    public function getBooks(): array
    {
        return $this->request([
            'action' => 'getBooks',
        ]);
    }

    public function addBook(array $book): array
    {
        return $this->request([
            'action' => 'addBook',
            'judul_buku' => $book['judul_buku'],
            'penulis' => $book['penulis'],
            'kategori' => $book['kategori'],
            'penerbit' => $book['penerbit'],
            'tahun_terbit' => $book['tahun_terbit'],
            'stok_tersedia' => $book['stok_tersedia'],
        ]);
    }

    public function updateBook(string $idBuku, array $book): array
    {
        return $this->request([
            'action' => 'updateBook',
            'id_buku' => $idBuku,
            'judul_buku' => $book['judul_buku'],
            'penulis' => $book['penulis'],
            'kategori' => $book['kategori'],
            'penerbit' => $book['penerbit'],
            'tahun_terbit' => $book['tahun_terbit'],
            'stok_tersedia' => $book['stok_tersedia'],
        ]);
    }

    public function deleteBook(string $idBuku): array
    {
        return $this->request([
            'action' => 'deleteBook',
            'id_buku' => $idBuku,
        ]);
    }

    // =====================================
    // DATA ANGGOTA
    // =====================================

    public function getMembers(): array
    {
        return $this->request([
            'action' => 'getMembers',
        ]);
    }

    public function addMember(array $member): array
    {
        return $this->request([
            'action' => 'addMember',
            'nama_anggota' => $member['nama_anggota'],
            'email' => $member['email'],
            'no_hp' => $member['no_hp'],
            'alamat' => $member['alamat'],
            'tanggal_daftar' => $member['tanggal_daftar'],
            'status' => $member['status'],
        ]);
    }

    public function updateMember(
        string $idAnggota,
        array $member
    ): array {
        return $this->request([
            'action' => 'updateMember',
            'id_anggota' => $idAnggota,
            'nama_anggota' => $member['nama_anggota'],
            'email' => $member['email'],
            'no_hp' => $member['no_hp'],
            'alamat' => $member['alamat'],
            'tanggal_daftar' => $member['tanggal_daftar'],
            'status' => $member['status'],
        ]);
    }

    public function deleteMember(string $idAnggota): array
    {
        return $this->request([
            'action' => 'deleteMember',
            'id_anggota' => $idAnggota,
        ]);
    }

    // =====================================
    // DATA PEMINJAMAN
    // =====================================

    public function getLoans(): array
    {
        return $this->request([
            'action' => 'getLoans',
        ]);
    }

    public function addLoan(array $loan): array
    {
        return $this->request([
            'action' => 'addLoan',
            'id_anggota' => $loan['id_anggota'],
            'id_buku' => $loan['id_buku'],
            'tanggal_pinjam' => $loan['tanggal_pinjam'],
            'batas_pengembalian' => $loan['batas_pengembalian'],
        ]);
    }

    // =====================================
    // DATA PENGEMBALIAN
    // =====================================

    public function getReturns(): array
    {
        return $this->request([
            'action' => 'getReturns',
        ]);
    }

    public function processReturn(array $return): array
    {
        return $this->request([
            'action' => 'processReturn',
            'id_peminjaman' => $return['id_peminjaman'],
            'tanggal_pengembalian' => $return['tanggal_pengembalian'],
        ]);
    }
}