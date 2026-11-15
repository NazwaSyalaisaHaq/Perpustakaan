<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GoogleSheetsService;

class BukuController extends Controller
{
    protected GoogleSheetsService $googleSheets;

    public function __construct(GoogleSheetsService $googleSheets)
    {
        $this->googleSheets = $googleSheets;
    }

    // Menampilkan halaman data buku
    public function index()
    {
        try {
            $result = $this->googleSheets->getBooks();

            if (($result['success'] ?? false) !== true) {
                throw new \RuntimeException(
                    $result['message'] ?? 'Gagal mengambil data buku.'
                );
            }

            $books = $result['data'] ?? [];

            return view('pages.buku', compact('books'));

        } catch (\Throwable $e) {
            report($e);

            return view('pages.buku', [
                'books' => [],
                'error' => 'Data buku belum dapat dimuat. Silakan coba lagi.'
            ]);
        }
    }

    // Menambahkan buku baru
    public function store(Request $request)
{
    $validated = $request->validate([
        'judul_buku' => 'required|string|max:255',
        'penulis' => 'required|string|max:255',
        'kategori' => 'required|string|max:100',
        'penerbit' => 'required|string|max:255',
        'tahun_terbit' => 'required|integer|min:1',
        'stok_tersedia' => 'required|integer|min:0',
    ]);

        try {
            $result = $this->googleSheets->addBook($validated);

            if (($result['success'] ?? false) !== true) {
                return back()->with(
                    'error',
                    $result['message'] ?? 'Gagal menambahkan buku.'
                );
            }

            return redirect('/buku')->with(
                'success',
                'Buku berhasil ditambahkan.'
            );

        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Terjadi kesalahan saat menyimpan data buku.'
            );
        }
    }

    // Mengedit data buku
    public function update(Request $request, string $id_buku)
    {
        $validated = $request->validate([
            'judul_buku' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1',
            'stok_tersedia' => 'required|integer|min:0',
        ]);

        try {
            $result = $this->googleSheets->updateBook(
                $id_buku,
                $validated
            );

            if (($result['success'] ?? false) !== true) {
                return back()->with(
                    'error',
                    $result['message'] ?? 'Gagal mengubah data buku.'
                );
            }

            return redirect('/buku')->with(
                'success',
                'Data buku berhasil diperbarui.'
            );

        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Terjadi kesalahan saat mengubah data buku.'
            );
        }
    }

    // Menghapus data buku
    public function destroy(string $id_buku)
    {
        try {
            $result = $this->googleSheets->deleteBook($id_buku);

            if (($result['success'] ?? false) !== true) {
                return back()->with(
                    'error',
                    $result['message'] ?? 'Gagal menghapus buku.'
                );
            }

            return redirect('/buku')->with(
                'success',
                'Buku berhasil dihapus.'
            );

        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Terjadi kesalahan saat menghapus buku.'
            );
        }
    }
}