@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<div class="dashboard-container">

    <!-- Judul Dashboard -->
    <div class="dashboard-heading">
        <div>
            <span class="heading-label">RINGKASAN PERPUSTAKAAN</span>
            <h1>Selamat Datang, Admin!</h1>
            <p>Berikut ringkasan aktivitas Perpustakaan Nusantara.</p>
        </div>
    </div>

    <!-- Statistik -->
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-icon green">📚</span>
                <span class="stat-label">KOLEKSI</span>
            </div>
            <h2>{{ $totalBooks ?? 0 }}</h2>
            <p>Judul Buku</p>
            <small>Total judul koleksi buku</small>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-icon blue">📖</span>
                <span class="stat-label">PERSEDIAAN</span>
            </div>
            <h2>{{ $totalStock ?? 0 }}</h2>
            <p>Total Stok</p>
            <small>Jumlah seluruh buku</small>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-icon orange">👥</span>
                <span class="stat-label">KEANGGOTAAN</span>
            </div>
            <h2>{{ $activeMembers ?? 0 }}</h2>
            <p>Anggota Aktif</p>
            <small>Anggota terdaftar</small>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-icon purple">📋</span>
                <span class="stat-label">SIRKULASI</span>
            </div>
            <h2>{{ $totalLoans ?? 0 }}</h2>
            <p>Buku Dipinjam</p>
            <small>Peminjaman berlangsung</small>
        </div>

    </div>

    <!-- Bagian Bawah Dashboard -->
    <div class="dashboard-bottom">

        <!-- Aktivitas Perpustakaan -->
        <div class="dashboard-card">

            <div class="card-heading">
                <div>
                    <h3>Aktivitas Perpustakaan</h3>
                    <p>Aktivitas terbaru di perpustakaan</p>
                </div>
            </div>

            
@if(!empty($activities) && count($activities) > 0)

    <div class="activity-list">

        @foreach($activities as $activity)

            <div class="collection-row activity-item">

                <div>
                    <strong>
                        @if($activity['jenis'] === 'Peminjaman')
                            📚 {{ $activity['nama_anggota'] }} meminjam buku
                        @elseif($activity['jenis'] === 'Pengembalian')
                            ↩️ {{ $activity['nama_anggota'] }} mengembalikan buku
                        @else
                            👤 {{ $activity['nama_anggota'] }} terdaftar sebagai anggota baru
                        @endif
                    </strong>

                    @if(!empty($activity['judul_buku']))
                        <p>
                            {{ $activity['judul_buku'] }}
                        </p>
                    @endif
                </div>

                <div class="activity-info">
                    <small>
                        {{ \Carbon\Carbon::parse($activity['tanggal'])
                            ->timezone('Asia/Makassar')
                            ->format('d-m-Y') }}
                    </small>
                </div>

            </div>

        @endforeach

    </div>

@else

    <div class="empty-state">
        <span>📚</span>
        <p>Belum ada aktivitas perpustakaan.</p>
    </div>

@endif

        </div>

        <!-- Informasi Koleksi -->
        <div class="dashboard-card">

            <div class="card-heading">
                <div>
                    <h3>Informasi Koleksi</h3>
                    <p>Ringkasan ketersediaan buku</p>
                </div>
            </div>

            <div class="collection-info">

                <div class="collection-row">
                    <span>Jumlah judul buku</span>
                    <strong>{{ $totalBooks ?? 0 }}</strong>
                </div>

                <div class="collection-row">
                    <span>Total stok tersedia</span>
                    <strong>{{ $totalStock ?? 0 }}</strong>
                </div>

                <div class="collection-row">
                    <span>Kategori buku</span>
                    <strong>{{ $totalCategories ?? 0 }}</strong>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection