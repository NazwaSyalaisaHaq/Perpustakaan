@extends('layouts.app')

@section('title', 'Data Buku')
@section('page-title', 'Data Buku')

@section('content')

@php
    $kategoriBuku = [
        'Fiksi',
        'Non-Fiksi',
        'Sains & Teknologi',
        'Anak & Remaja'
    ];
@endphp

<div class="buku-page">

    {{-- HEADER HALAMAN --}}
    <div class="buku-header">
        <div>
            <h1>Data Buku</h1>
            <p>Kelola koleksi, stok, dan status ketersediaan setiap judul di perpustakaan.</p>
        </div>

        <button type="button" class="btn-tambah-buku" id="btnTambahBuku">
            <span>+</span> Tambah Buku Baru
        </button>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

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

    @if(isset($error))
        <div class="alert-error">
            {{ $error }}
        </div>
    @endif

    {{-- NOTIFIKASI JIKA DATA BUKU KOSONG --}}
    @if(
        !isset($error) &&
        !session('error') &&
        !$errors->any() &&
        collect($books)->filter(fn ($book) => !empty($book['id_buku']))->isEmpty()
    )
        <div class="alert-info">
            Belum ada data buku. Silakan tambahkan koleksi buku baru.
        </div>
    @endif

    {{-- DAFTAR BUKU --}}
    <div class="buku-container">

        {{-- PENCARIAN DAN FILTER --}}
        <div class="buku-toolbar">
            <div class="buku-filter">

                <input
                    type="text"
                    id="searchBuku"
                    placeholder="Cari judul, penulis, atau ID buku..."
                >

                <select id="filterKategori">
                    <option value="">Semua Kategori</option>

                    @foreach($kategoriBuku as $kategori)
                        <option value="{{ $kategori }}">
                            {{ $kategori }}
                        </option>
                    @endforeach
                </select>

            </div>

            <div class="jumlah-buku">
                {{ collect($books)->filter(fn ($book) => !empty($book['id_buku']))->count() }} judul ditampilkan
            </div>
        </div>

        {{-- TABEL BUKU --}}
        <div class="tabel-buku-wrapper">
            <table class="tabel-buku" id="tabelBuku">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Buku</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse(collect($books)->filter(fn ($book) => !empty($book['id_buku'])) as $book)

                        <tr class="baris-buku">

                            {{-- NOMOR --}}
                            <td>{{ $loop->iteration }}</td>

                            {{-- INFORMASI BUKU --}}
                            <td>
                                <div class="info-buku">
                                    <div class="ikon-buku">
                                        <span>▤</span>
                                    </div>

                                    <div>
                                        <strong>{{ $book['judul_buku'] ?? '-' }}</strong>
                                        <small>{{ $book['id_buku'] }}</small>
                                    </div>
                                </div>
                            </td>

                            {{-- KATEGORI --}}
                            <td>
                                <span class="kategori-buku">
                                    {{ $book['kategori'] ?? '-' }}
                                </span>
                            </td>

                            {{-- PENULIS --}}
                            <td>{{ $book['penulis'] ?? '-' }}</td>

                            {{-- PENERBIT --}}
                            <td>{{ $book['penerbit'] ?? '-' }}</td>

                            {{-- TAHUN --}}
                            <td>{{ $book['tahun_terbit'] ?? '-' }}</td>

                            {{-- STOK --}}
                            <td>
                                <strong>{{ $book['stok_tersedia'] ?? 0 }}</strong>
                            </td>

                            {{-- STATUS BUKU --}}
                            <td>
                                @if((int) ($book['stok_tersedia'] ?? 0) > 0)
                                    <span class="status-buku tersedia">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="status-buku habis">
                                        Habis
                                    </span>
                                @endif
                            </td>

                            {{-- TOMBOL AKSI --}}
                            <td>
                                <div class="aksi-buku">

                                    {{-- DETAIL --}}
                                    <button
                                        type="button"
                                        class="btn-detail"
                                        title="Lihat detail buku"
                                        data-id="{{ $book['id_buku'] }}"
                                        data-judul="{{ $book['judul_buku'] ?? '' }}"
                                        data-penulis="{{ $book['penulis'] ?? '' }}"
                                        data-kategori="{{ $book['kategori'] ?? '' }}"
                                        data-penerbit="{{ $book['penerbit'] ?? '' }}"
                                        data-tahun="{{ $book['tahun_terbit'] ?? '' }}"
                                        data-stok="{{ $book['stok_tersedia'] ?? 0 }}"
                                    >
                                        <i class="fa-solid fa-eye"></i>
                                    </button>

                                    {{-- EDIT --}}
                                    <button
                                        type="button"
                                        class="btn-edit"
                                        title="Edit buku"
                                        data-id="{{ $book['id_buku'] }}"
                                        data-judul="{{ $book['judul_buku'] ?? '' }}"
                                        data-penulis="{{ $book['penulis'] ?? '' }}"
                                        data-kategori="{{ $book['kategori'] ?? '' }}"
                                        data-penerbit="{{ $book['penerbit'] ?? '' }}"
                                        data-tahun="{{ $book['tahun_terbit'] ?? '' }}"
                                        data-stok="{{ $book['stok_tersedia'] ?? 0 }}"
                                    >
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>

                                    {{-- HAPUS --}}
                                    <form
                                        action="{{ route('buku.destroy', ['id_buku' => $book['id_buku']]) }}"
                                        method="POST"
                                        class="form-hapus-buku"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus buku ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn-hapus"
                                            title="Hapus buku"
                                        >
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="data-kosong">
                                <div>
                                    <span>▤</span>
                                    <p>Belum ada data buku.</p>
                                    <small>Silakan tambahkan koleksi buku baru.</small>
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- FOOTER TABEL --}}
        <div class="buku-footer">
            <span>
                Menampilkan {{ collect($books)->filter(fn ($book) => !empty($book['id_buku']))->count() }} data buku
            </span>
        </div>

    </div>

</div>


{{-- =========================================
     MODAL TAMBAH DAN EDIT BUKU
========================================= --}}

<div class="modal-overlay" id="modalBuku">

    <div class="modal-buku">

        {{-- HEADER MODAL --}}
        <div class="modal-header">
            <div>
                <h2 id="judulModal">Tambah Buku Baru</h2>
                <p>Lengkapi informasi koleksi buku perpustakaan.</p>
            </div>

            <button
                type="button"
                class="btn-tutup-modal"
                id="btnTutupModal"
            >
                &times;
            </button>
        </div>

        {{-- FORM BUKU --}}
        <form
            id="formBuku"
            method="POST"
            action="{{ route('buku.store') }}"
            data-store-url="{{ route('buku.store') }}"
            data-update-url="{{ url('/buku') }}"
        >

            @csrf

            <input type="hidden" id="id_buku" name="id_buku">

            {{-- JUDUL BUKU --}}
            <div class="form-group full-width">
                <label for="judul_buku">Judul Buku</label>

                <input
                    type="text"
                    id="judul_buku"
                    name="judul_buku"
                    placeholder="Contoh: Bumi Manusia"
                    maxlength="255"
                    required
                >
            </div>

            {{-- PENULIS DAN KATEGORI --}}
            <div class="form-grid">

                <div class="form-group">
                    <label for="penulis">Penulis</label>

                    <input
                        type="text"
                        id="penulis"
                        name="penulis"
                        placeholder="Nama penulis"
                        maxlength="255"
                        required
                    >
                </div>

                {{-- DROPDOWN KATEGORI --}}
                <div class="form-group">
                    <label for="kategori">Kategori</label>

                    <select
                        id="kategori"
                        name="kategori"
                        required
                    >
                        <option value="" disabled selected>
                            Pilih Kategori
                        </option>

                        @foreach($kategoriBuku as $kategori)
                            <option value="{{ $kategori }}">
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- PENERBIT --}}
                <div class="form-group">
                    <label for="penerbit">Penerbit</label>

                    <input
                        type="text"
                        id="penerbit"
                        name="penerbit"
                        placeholder="Nama penerbit"
                        maxlength="255"
                        required
                    >
                </div>

                {{-- TAHUN TERBIT --}}
                <div class="form-group">
                    <label for="tahun_terbit">Tahun Terbit</label>

                    <input
                        type="number"
                        id="tahun_terbit"
                        name="tahun_terbit"
                        placeholder="Contoh: 2024"
                        min="1"
                        required
                    >
                </div>

            </div>

            {{-- STOK --}}
            <div class="form-group full-width">
                <label for="stok_tersedia">Stok Tersedia</label>

                <input
                    type="number"
                    id="stok_tersedia"
                    name="stok_tersedia"
                    placeholder="Jumlah buku"
                    min="0"
                    required
                >

                <small>
                    Masukkan jumlah buku yang tersedia.
                </small>
            </div>

            {{-- TOMBOL MODAL --}}
            <div class="modal-footer">

                <button
                    type="button"
                    class="btn-batal"
                    id="btnBatal"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="btn-simpan"
                    id="btnSimpan"
                >
                    Tambah Buku
                </button>

            </div>

        </form>

    </div>

</div>


{{-- =========================================
     MODAL DETAIL BUKU
========================================= --}}

<div class="modal-overlay" id="modalDetailBuku">

    <div class="modal-buku">

        {{-- HEADER DETAIL --}}
        <div class="modal-header">
            <div>
                <h2>Detail Buku</h2>
                <p>Informasi lengkap koleksi buku.</p>
            </div>

            <button
                type="button"
                class="btn-tutup-modal"
                id="btnTutupDetail"
            >
                &times;
            </button>
        </div>

        {{-- INFORMASI DETAIL --}}
        <div class="detail-buku-content">

            <p>
                <strong>ID Buku:</strong>
                <span id="detailId"></span>
            </p>

            <p>
                <strong>Judul Buku:</strong>
                <span id="detailJudul"></span>
            </p>

            <p>
                <strong>Penulis:</strong>
                <span id="detailPenulis"></span>
            </p>

            <p>
                <strong>Kategori:</strong>
                <span id="detailKategori"></span>
            </p>

            <p>
                <strong>Penerbit:</strong>
                <span id="detailPenerbit"></span>
            </p>

            <p>
                <strong>Tahun Terbit:</strong>
                <span id="detailTahun"></span>
            </p>

            <p>
                <strong>Stok Tersedia:</strong>
                <span id="detailStok"></span>
            </p>

        </div>

    </div>

</div>

@endsection