<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GoogleSheetsService;

class AnggotaController extends Controller
{
    protected GoogleSheetsService $googleSheets;

    public function __construct(GoogleSheetsService $googleSheets)
    {
        $this->googleSheets = $googleSheets;
    }

    // Menampilkan seluruh data anggota
    public function index()
    {
        try {
            $result = $this->googleSheets->getMembers();

            if (($result['success'] ?? false) !== true) {
                throw new \RuntimeException(
                    $result['message'] ?? 'Gagal mengambil data anggota.'
                );
            }

            $members = $result['data'] ?? [];

            return view('pages.anggota', compact('members'));

        } catch (\Throwable $e) {
            report($e);

            return view('pages.anggota', [
                'members' => [],
                'error' => 'Data anggota belum dapat dimuat. Silakan coba lagi.'
            ]);
        }
    }

    // Menambahkan anggota baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_anggota' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string|max:500',
            'tanggal_daftar' => 'required|date_format:Y-m-d',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        try {
            $result = $this->googleSheets->addMember($validated);

            if (($result['success'] ?? false) !== true) {
                return back()->with(
                    'error',
                    $result['message'] ?? 'Gagal menambahkan anggota.'
                );
            }

            return redirect('/anggota')->with(
                'success',
                'Anggota berhasil ditambahkan.'
            );

        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Terjadi kesalahan saat menyimpan data anggota.'
            );
        }
    }

    // Memperbarui data anggota
    public function update(Request $request, string $id_anggota)
    {
        $validated = $request->validate([
            'nama_anggota' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string|max:500',
            'tanggal_daftar' => 'required|date_format:Y-m-d',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        try {
            $result = $this->googleSheets->updateMember(
                $id_anggota,
                $validated
            );

            if (($result['success'] ?? false) !== true) {
                return back()->with(
                    'error',
                    $result['message'] ?? 'Gagal memperbarui anggota.'
                );
            }

            return redirect('/anggota')->with(
                'success',
                'Data anggota berhasil diperbarui.'
            );

        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Terjadi kesalahan saat memperbarui data anggota.'
            );
        }
    }

    // Menghapus anggota
    public function destroy(string $id_anggota)
    {
        try {
            $result = $this->googleSheets->deleteMember($id_anggota);

            if (($result['success'] ?? false) !== true) {
                return back()->with(
                    'error',
                    $result['message'] ?? 'Gagal menghapus anggota.'
                );
            }

            return redirect('/anggota')->with(
                'success',
                'Anggota berhasil dihapus.'
            );

        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Terjadi kesalahan saat menghapus anggota.'
            );
        }
    }
}