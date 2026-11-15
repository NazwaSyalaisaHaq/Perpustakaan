<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Kata Sandi - Perpustakaan Nusantara</title>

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

            <h1>Buat kata sandi baru</h1>

            <p class="description">
                Silakan buat kata sandi baru untuk akun administrator Anda.
            </p>

            @if(session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="password">KATA SANDI BARU</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan kata sandi baru"
                        minlength="8"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password_confirmation">KONFIRMASI KATA SANDI</label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Masukkan ulang kata sandi baru"
                        minlength="8"
                        required
                    >
                </div>

                <button type="submit" class="login-button">
                    Simpan Kata Sandi Baru
                    <span>→</span>
                </button>

            </form>

        </section>

    </main>

</body>
</html>