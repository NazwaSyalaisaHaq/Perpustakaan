<?php

namespace App\Http\Controllers;

use App\Services\GoogleSheetsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Throwable;

class ProfileController extends Controller
{
    protected GoogleSheetsService $googleSheets;

    public function __construct(GoogleSheetsService $googleSheets)
    {
        $this->googleSheets = $googleSheets;
    }

    /**
     * Menampilkan profil administrator.
     */
    public function index()
    {
        try {
            $sessionAdmin = session('admin');

            if (!$sessionAdmin || empty($sessionAdmin['email'])) {
                return redirect('/login');
            }

            $admin = $this->googleSheets->getAdminByEmail(
                $sessionAdmin['email']
            );

            if (!$admin) {
                return redirect('/login')
                    ->with('error', 'Data administrator tidak ditemukan.');
            }

            return view('pages.profil', [
                'admin' => [
                    'id_admin' => $admin['id_admin'],
                    'email' => $admin['email'],
                ],
            ]);

        } catch (Throwable $e) {
            Log::error('Gagal memuat profil admin: ' . $e->getMessage());

            return back()->with(
                'error',
                'Profil administrator gagal dimuat.'
            );
        }
    }

    /**
     * Memproses perubahan password administrator.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'password_lama' => ['required', 'string'],
            'password_baru' => ['required', 'string', 'min:8'],
            'password_baru_confirmation' => [
                'required',
                'same:password_baru',
            ],
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'password_baru_confirmation.required' => 'Konfirmasi password wajib diisi.',
            'password_baru_confirmation.same' => 'Konfirmasi password tidak sama.',
        ]);

        try {
            $sessionAdmin = session('admin');

            if (!$sessionAdmin || empty($sessionAdmin['email'])) {
                return redirect('/login');
            }

            // Mengambil data administrator dari Google Sheets.
            $admin = $this->googleSheets->getAdminByEmail(
                $sessionAdmin['email']
            );

            if (!$admin) {
                return back()->with(
                    'error',
                    'Data administrator tidak ditemukan.'
                );
            }

            // Memeriksa password lama.
            if (!Hash::check(
                $validated['password_lama'],
                $admin['password']
            )) {
                return back()
                    ->withErrors([
                        'password_lama' => 'Password lama tidak sesuai.',
                    ])
                    ->withInput();
            }

            // Memastikan password baru berbeda dari password lama.
            if (Hash::check(
                $validated['password_baru'],
                $admin['password']
            )) {
                return back()->withErrors([
                    'password_baru' => 'Password baru harus berbeda dari password lama.',
                ]);
            }

            // Membuat hash password baru.
            $passwordHash = Hash::make($validated['password_baru']);

            // Memperbarui password di Google Sheets.
            $this->googleSheets->updateAdminPassword(
                $admin['id_admin'],
                $passwordHash
            );

            return redirect()
                ->route('profil.index')
                ->with('success', 'Password berhasil diperbarui.');

        } catch (Throwable $e) {
            Log::error('Gagal memperbarui password admin: ' . $e->getMessage());

            return back()->with(
                'error',
                'Password gagal diperbarui. Silakan coba lagi.'
            );
        }
    }
}