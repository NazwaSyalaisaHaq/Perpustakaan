<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - Perpustakaan Nusantara</title>

    {{-- FONT AWESOME --}}
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    {{-- CSS DASHBOARD --}}
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    {{-- CSS DATA BUKU --}}
    @if(request()->is('buku'))
        <link rel="stylesheet" href="{{ asset('css/buku.css') }}">
    @endif

    {{-- CSS DATA ANGGOTA --}}
    @if(request()->is('anggota'))
        <link rel="stylesheet" href="{{ asset('css/anggota.css') }}">
    @endif

    {{-- CSS DATA PEMINJAMAN --}}
    @if(request()->is('peminjaman'))
        <link rel="stylesheet" href="{{ asset('css/peminjaman.css') }}">
    @endif

    {{-- CSS DATA PENGEMBALIAN --}}
    @if(request()->is('pengembalian'))
        <link rel="stylesheet" href="{{ asset('css/pengembalian.css') }}">
    @endif

    {{-- CSS PROFIL --}}
    @if(request()->is('profil'))
        <link rel="stylesheet" href="{{ asset('css/profil.css') }}">
    @endif

    {{-- CSS TAMBAHAN DARI HALAMAN --}}
    @stack('styles')

</head>

<body>

    <div class="app-container">

        {{-- SIDEBAR --}}
        @include('partials.sidebar')

        <div class="main-container">

            {{-- NAVBAR --}}
            @include('partials.navbar')

            {{-- KONTEN HALAMAN --}}
            <main class="main-content">
                @yield('content')
            </main>

        </div>

    </div>

    {{-- JAVASCRIPT DATA BUKU --}}
    @if(request()->is('buku'))
        <script src="{{ asset('js/buku.js') }}"></script>
    @endif

    {{-- JAVASCRIPT DATA ANGGOTA --}}
    @if(request()->is('anggota'))
        <script src="{{ asset('js/anggota.js') }}"></script>
    @endif

    {{-- JAVASCRIPT DATA PEMINJAMAN --}}
    @if(request()->is('peminjaman'))
        <script src="{{ asset('js/peminjaman.js') }}"></script>
    @endif

    {{-- JAVASCRIPT DATA PENGEMBALIAN --}}
    @if(request()->is('pengembalian'))
        <script src="{{ asset('js/pengembalian.js') }}"></script>
    @endif

</body>
</html>