<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Services\GoogleSheetsService;

class AuthController extends Controller
{
    protected GoogleSheetsService $googleSheets;

    public function __construct(GoogleSheetsService $googleSheets)
    {
        $this->googleSheets = $googleSheets;
    }

    // =====================================
    // LOGIN ADMIN
    // =====================================

    public function showLogin()
    {
        if (Session::has('admin')) {
            return redirect('/dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        try {
            $admin = $this->googleSheets->getAdminByEmail(
                trim($request->email)
            );

            if (
                !$admin ||
                !Hash::check($request->password, $admin['password'])
            ) {
                return back()
                    ->with('error', 'Email atau kata sandi salah.')
                    ->withInput($request->only('email'));
            }

            $request->session()->regenerate();

            $request->session()->put('admin', [
                'id_admin' => $admin['id_admin'],
                'email' => $admin['email'],
            ]);

            return redirect('/dashboard');

        } catch (\Throwable $e) {
            report($e);

            return back()
                ->with('error', 'Tidak dapat menghubungi server. Silakan coba lagi.')
                ->withInput($request->only('email'));
        }
    }

    // =====================================
    // LUPA PASSWORD
    // =====================================

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // Mengirim OTP ke email administrator
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $email = strtolower(trim($request->email));

        $key = hash('sha256', $email);

        $otpKey = 'password_reset_otp_' . $key;
        $cooldownKey = 'password_reset_cooldown_' . $key;

        // Membatasi pengiriman OTP
        if (Cache::has($cooldownKey)) {
            return back()
                ->with('error', 'Silakan tunggu 60 detik sebelum meminta OTP kembali.')
                ->withInput();
        }

        try {
            $admin = $this->googleSheets->getAdminByEmail($email);

            // Pesan umum untuk email yang tidak terdaftar
            if (!$admin) {
                return back()->with(
                    'success',
                    'Jika email terdaftar, kode OTP akan dikirimkan.'
                );
            }

            // Membuat OTP baru
            $otp = (string) random_int(100000, 999999);

            // Menghapus OTP lama
            Cache::forget($otpKey);

            $expiresAt = now()->addMinutes(5)->timestamp;

            // Menyimpan hash OTP
            Cache::put($otpKey, [
                'admin_id' => $admin['id_admin'],
                'otp_hash' => Hash::make($otp),
                'attempts' => 0,
                'expires_at' => $expiresAt,
            ], now()->addMinutes(5));

            // Jeda pengiriman ulang 60 detik
            Cache::put(
                $cooldownKey,
                true,
                now()->addSeconds(60)
            );

            // Mengirim OTP melalui Gmail
            Mail::raw(
                "Halo Administrator,\n\n"
                . "Anda meminta kode OTP untuk mengatur ulang kata sandi Perpustakaan Nusantara.\n\n"
                . "Kode OTP Anda: {$otp}\n\n"
                . "Kode berlaku selama 5 menit dan hanya dapat digunakan satu kali.\n"
                . "Jangan berikan kode ini kepada siapa pun.\n\n"
                . "Jika Anda tidak meminta kode ini, abaikan email ini.\n\n"
                . "Salam,\nSistem Informasi Perpustakaan",
                function ($message) use ($email) {
                    $message->to($email)
                        ->subject('Kode OTP Reset Password - Perpustakaan Nusantara');
                }
            );

            // Menghapus akses reset sebelumnya
            $request->session()->forget([
                'password_reset_email',
                'password_reset_token',
            ]);

            $request->session()->put(
                'password_reset_email',
                $email
            );

            return redirect()
                ->route('password.verify')
                ->with('success', 'Kode OTP berhasil dikirim ke email Anda.');

        } catch (\Throwable $e) {
            Cache::forget($otpKey);
            Cache::forget($cooldownKey);

            report($e);

            return back()
                ->with('error', 'Gagal mengirim kode OTP. Silakan coba kembali.')
                ->withInput();
        }
    }

    // =====================================
    // VERIFIKASI OTP
    // =====================================

    public function showVerifyOtp(Request $request)
    {
        $email = $request->session()->get('password_reset_email');

        if (!$email) {
            return redirect()
                ->route('password.request')
                ->with('error', 'Silakan masukkan email terlebih dahulu.');
        }

        $otpKey = 'password_reset_otp_' . hash('sha256', $email);

        if (!Cache::has($otpKey)) {
            $request->session()->forget('password_reset_email');

            return redirect()
                ->route('password.request')
                ->with('error', 'Kode OTP sudah kedaluwarsa. Silakan minta kode baru.');
        }

        return view('auth.verify-otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $email = $request->session()->get('password_reset_email');

        if (!$email) {
            return redirect()->route('password.request');
        }

        $otpKey = 'password_reset_otp_' . hash('sha256', $email);

        $data = Cache::get($otpKey);

        if (!$data || now()->timestamp >= $data['expires_at']) {
            Cache::forget($otpKey);

            return redirect()
                ->route('password.request')
                ->with('error', 'Kode OTP sudah kedaluwarsa. Silakan minta kode baru.');
        }

        if ($data['attempts'] >= 5) {
            Cache::forget($otpKey);

            return redirect()
                ->route('password.request')
                ->with('error', 'Batas percobaan OTP telah tercapai. Silakan minta kode baru.');
        }

        // Menghitung setiap percobaan
        $data['attempts']++;

        $remainingSeconds = max(
            1,
            $data['expires_at'] - now()->timestamp
        );

        // Memeriksa OTP
        if (!Hash::check($request->otp, $data['otp_hash'])) {

            if ($data['attempts'] >= 5) {
                Cache::forget($otpKey);

                return redirect()
                    ->route('password.request')
                    ->with('error', 'Batas percobaan OTP telah tercapai. Silakan minta kode baru.');
            }

            Cache::put(
                $otpKey,
                $data,
                now()->addSeconds($remainingSeconds)
            );

            return back()->with(
                'error',
                'Kode OTP yang Anda masukkan salah.'
            );
        }

        // OTP benar: hapus OTP agar tidak dapat digunakan ulang
        Cache::forget($otpKey);

        // Membuat token reset password sementara
        $resetToken = Str::random(64);

        $resetKey = 'password_reset_verified_' . hash(
            'sha256',
            $resetToken
        );

        Cache::put($resetKey, [
            'admin_id' => $data['admin_id'],
            'email' => $email,
        ], now()->addMinutes(5));

        // Menyimpan token ke session
        $request->session()->put(
            'password_reset_token',
            $resetToken
        );

        return redirect()->route('password.reset');
    }

    // =====================================
    // RESET PASSWORD
    // =====================================

    public function showResetPassword(Request $request)
    {
        $token = $request->session()->get('password_reset_token');

        if (!$token) {
            return redirect()
                ->route('password.request')
                ->with('error', 'Silakan verifikasi kode OTP terlebih dahulu.');
        }

        $resetKey = 'password_reset_verified_' . hash(
            'sha256',
            $token
        );

        if (!Cache::has($resetKey)) {
            $request->session()->forget([
                'password_reset_email',
                'password_reset_token',
            ]);

            return redirect()
                ->route('password.request')
                ->with('error', 'Sesi reset password sudah kedaluwarsa.');
        }

        return view('auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        $token = $request->session()->get('password_reset_token');

        if (!$token) {
            return redirect()->route('password.request');
        }

        $resetKey = 'password_reset_verified_' . hash(
            'sha256',
            $token
        );

        $resetData = Cache::get($resetKey);

        if (!$resetData) {
            $request->session()->forget([
                'password_reset_email',
                'password_reset_token',
            ]);

            return redirect()
                ->route('password.request')
                ->with('error', 'Sesi reset password sudah kedaluwarsa.');
        }

        try {
            $admin = $this->googleSheets->getAdminByEmail(
                $resetData['email']
            );

            if (
                !$admin ||
                $admin['id_admin'] !== $resetData['admin_id']
            ) {
                throw new \RuntimeException(
                    'Data administrator tidak sesuai.'
                );
            }

            // Membuat hash password baru
            $passwordHash = Hash::make($validated['password']);

            // Memperbarui password pada Google Sheets
            $this->googleSheets->updateAdminPassword(
                $admin['id_admin'],
                $passwordHash
            );

            // Menghapus token setelah berhasil digunakan
            Cache::forget($resetKey);

            $request->session()->forget([
                'password_reset_email',
                'password_reset_token',
            ]);

            return redirect()
                ->route('login')
                ->with(
                    'success',
                    'Password berhasil diperbarui. Silakan login menggunakan password baru.'
                );

        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Password gagal diperbarui. Silakan coba kembali.'
            );
        }
    }

    // =====================================
    // LOGOUT ADMIN
    // =====================================

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')
            ->with('success', 'Anda berhasil keluar.');
    }
}