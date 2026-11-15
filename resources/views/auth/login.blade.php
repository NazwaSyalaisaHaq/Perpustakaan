<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Perpustakaan Nusantara</title>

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

            <h1>Masuk sebagai admin</h1>

            <p class="description">
                Gunakan akun pengelola perpustakaan Anda untuk
                membuka dashboard.
            </p>

            @if(session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
    <div class="toast-notification toast-success" id="successToast">
        <div class="toast-icon">
            ✓
        </div>

        <div class="toast-content">
            <strong>Berhasil!</strong>
            <p>{{ session('success') }}</p>
        </div>

        <button type="button" class="toast-close"
            onclick="document.getElementById('successToast').remove()">
            &times;
        </button>
    </div>
@endif

            @if($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">EMAIL PENGELOLA</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Masukkan email"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">KATA SANDI</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan kata sandi"
                        required
                    >
                </div>

                <div class="form-options">
                    <a href="{{ route('password.request') }}" class="forgot-password">
                        Lupa kata sandi?
                    </a>
                </div>

                <button type="submit" class="login-button">
                    Masuk ke dashboard
                    <span>→</span>
                </button>

            </form>

            <div class="notice">
                <span class="notice-icon">♧</span>

                <p>
                    Panel ini hanya untuk pengelola perpustakaan.
                    Anggota tidak memiliki akses masuk ke halaman ini.
                </p>
            </div>

        </section>

    </main>

</body>
</html>