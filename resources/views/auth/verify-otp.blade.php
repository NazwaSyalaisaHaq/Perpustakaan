<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - Perpustakaan Nusantara</title>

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

            <h1>Verifikasi OTP</h1>

            <p class="description">
                Masukkan kode OTP 6 digit yang telah kami kirimkan
                ke email administrator Anda.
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

            <form action="{{ route('password.verify.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="otp">KODE OTP</label>

                    <input
                        type="text"
                        id="otp"
                        name="otp"
                        placeholder="Masukkan 6 digit kode OTP"
                        maxlength="6"
                        inputmode="numeric"
                        pattern="[0-9]{6}"
                        autocomplete="one-time-code"
                        required
                    >
                </div>

                <button type="submit" class="login-button">
                    Verifikasi Kode
                    <span>→</span>
                </button>

            </form>

            <div class="form-options" style="margin-top: 20px;">
                <a href="{{ route('password.request') }}" class="forgot-password">
                    ← Kembali
                </a>
            </div>

            <div class="notice">
                <span class="notice-icon">♧</span>
                <p>
                    Kode OTP hanya berlaku selama 5 menit.
                    Jangan berikan kode kepada siapa pun.
                </p>
            </div>

        </section>

    </main>

</body>
</html>