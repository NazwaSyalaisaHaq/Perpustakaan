<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - Perpustakaan Nusantara</title>

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

    <main class="login-container">

        <div class="brand">
            <div class="brand-icon">▣</div>

            <div class="brand-info">
                <h2>Perpustakaan Nusantara</h2>
                <span>PANEL PENGELOLA</span>
            </div>
        </div>

        <section class="login-content">

            <h1>Lupa kata sandi?</h1>

            <p class="description">
                Masukkan email administrator yang terdaftar.
                Kami akan mengirimkan kode OTP untuk mengatur ulang kata sandi.
            </p>

            @if(session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('password.sendOtp') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">EMAIL PENGELOLA</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Masukkan email administrator"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <button type="submit" class="login-button">
                    Kirim Kode OTP
                    <span>→</span>
                </button>

            </form>

            <div class="form-options" style="margin-top: 20px;">
                <a href="{{ route('login') }}" class="forgot-password">
                    ← Kembali ke halaman login
                </a>
            </div>

        </section>

    </main>

</body>
</html>