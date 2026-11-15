@extends('layouts.app')

@section('title', 'Data Peminjaman')
@section('page-title', 'Data Peminjaman')

@section('content')

<div class="peminjaman-page">

    {{-- HEADER --}}
    <div class="peminjaman-header">
        <div>
            <h1>Data Peminjaman</h1>
            <p>Kelola pencatatan peminjaman buku perpustakaan.</p>
        </div>

        <button
            type="button"
            class="btn-tambah-peminjaman"
            id="btnTambahPeminjaman"
        >
            <i class="fa-solid fa-plus"></i>
            Tambah Peminjaman
        </button>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert-peminjaman alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('api_error'))
        <div class="alert-peminjaman alert-error">
            {{ session('api_error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-peminjaman alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if(!empty($error))
        <div class="alert-peminjaman alert-error">
            Data peminjaman belum dapat dimuat: {{ $error }}
        </div>
    @endif

    {{-- TABEL PEMINJAMAN --}}
    <div class="peminjaman-container">

        <div class="peminjaman-toolbar">

            <div class="peminjaman-filter">

                <input
                    type="text"
                    id="searchPeminjaman"
                    placeholder="Cari anggota atau judul buku..."
                >

                <select id="filterStatusPeminjaman">
                    <option value="">Semua Status</option>
                    <option value="Dipinjam">Dipinjam</option>
                    <option value="Dikembalikan">Dikembalikan</option>
                </select>

            </div>

            <span class="jumlah-peminjaman">
                Total: {{ count($loans) }} peminjaman
            </span>

        </div>

        <div class="tabel-peminjaman-wrapper">

            <table class="tabel-peminjaman">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Peminjaman</th>
                        <th>Anggota</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Batas Pengembalian</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($loans as $index => $loan)

                        @if(!empty($loan['id_peminjaman']))

                            <tr class="baris-peminjaman">

                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <strong>
                                        {{ $loan['id_peminjaman'] }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $loan['nama_anggota'] ?? '-' }}
                                </td>

                                <td>
                                    {{ $loan['judul_buku'] ?? '-' }}
                                </td>

                                <td>
                                    {{ !empty($loan['tanggal_pinjam'])
                                        ? \Carbon\Carbon::parse($loan['tanggal_pinjam'])
                                            ->timezone('Asia/Makassar')
                                            ->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ !empty($loan['batas_pengembalian'])
                                        ? \Carbon\Carbon::parse($loan['batas_pengembalian'])
                                            ->timezone('Asia/Makassar')
                                            ->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td>
                                    <span class="status-peminjaman
                                        {{ strtolower($loan['status'] ?? '') === 'dipinjam' ? 'dipinjam' : 'dikembalikan' }}">
                                        {{ $loan['status'] ?? '-' }}
                                    </span>
                                </td>

                                {{-- TOMBOL LIHAT DETAIL --}}
                                <td>
                                    <div class="aksi-peminjaman">

                                        <button
                                            type="button"
                                            class="btn-detail-peminjaman"
                                            title="Lihat Detail"

                                            data-id="{{ $loan['id_peminjaman'] }}"
                                            data-id-anggota="{{ $loan['id_anggota'] ?? '-' }}"
                                            data-nama-anggota="{{ $loan['nama_anggota'] ?? '-' }}"
                                            data-id-buku="{{ $loan['id_buku'] ?? '-' }}"
                                            data-judul-buku="{{ $loan['judul_buku'] ?? '-' }}"

                                            {{-- TANGGAL SUDAH DIFORMAT --}}
                                            data-tanggal-pinjam="{{ !empty($loan['tanggal_pinjam'])
                                                ? \Carbon\Carbon::parse($loan['tanggal_pinjam'])
                                                    ->timezone('Asia/Makassar')
                                                    ->format('d-m-Y')
                                                : '-' }}"

                                            data-batas-pengembalian="{{ !empty($loan['batas_pengembalian'])
                                                ? \Carbon\Carbon::parse($loan['batas_pengembalian'])
                                                    ->timezone('Asia/Makassar')
                                                    ->format('d-m-Y')
                                                : '-' }}"

                                            data-status="{{ $loan['status'] ?? '-' }}"
                                        >
                                            <i class="fa-solid fa-eye"></i>
                                        </button>

                                    </div>
                                </td>

                            </tr>

                        @endif

                    @empty

                        <tr>
                            <td colspan="8" class="data-kosong-peminjaman">
                                <i class="fa-solid fa-book-open"></i>
                                <p>Belum ada data peminjaman.</p>
                                <small>
                                    Silakan tambahkan peminjaman baru.
                                </small>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


{{-- =================================
     MODAL TAMBAH PEMINJAMAN
================================= --}}

<div class="modal-overlay" id="modalPeminjaman">

    <div class="modal-peminjaman">

        <div class="modal-header">

            <div>
                <h2>Tambah Peminjaman</h2>
                <p>Masukkan informasi peminjaman buku.</p>
            </div>

            <button
                type="button"
                class="btn-tutup-modal"
            >
                &times;
            </button>

        </div>

        <form
            action="{{ route('peminjaman.store') }}"
            method="POST"
            id="formPeminjaman"
        >

            @csrf

            <div class="form-peminjaman-content">

                {{-- NAMA ANGGOTA --}}
                <div class="form-group">

                    <label for="id_anggota">
                        Nama Anggota
                    </label>

                    <select
                        name="id_anggota"
                        id="id_anggota"
                        required
                    >

                        <option value="">
                            Pilih Anggota
                        </option>

                        @foreach($members as $member)

                            <option
                                value="{{ $member['id_anggota'] }}"
                                {{ old('id_anggota') == $member['id_anggota'] ? 'selected' : '' }}
                            >
                                {{ $member['nama_anggota'] }}
                                ({{ $member['id_anggota'] }})
                            </option>

                        @endforeach

                    </select>

                    @if(count($members) === 0)
                        <small class="info-peminjaman">
                            Belum ada anggota aktif.
                        </small>
                    @endif

                </div>

                {{-- JUDUL BUKU --}}
                <div class="form-group">

                    <label for="id_buku">
                        Judul Buku
                    </label>

                    <select
                        name="id_buku"
                        id="id_buku"
                        required
                    >

                        <option value="">
                            Pilih Buku
                        </option>

                        @foreach($books as $book)

                            <option
                                value="{{ $book['id_buku'] }}"
                                {{ old('id_buku') == $book['id_buku'] ? 'selected' : '' }}
                            >
                                {{ $book['judul_buku'] }}
                                (Stok: {{ $book['stok_tersedia'] }})
                            </option>

                        @endforeach

                    </select>

                    @if(count($books) === 0)
                        <small class="info-peminjaman">
                            Tidak ada buku yang stoknya tersedia.
                        </small>
                    @endif

                </div>

                {{-- TANGGAL --}}
                <div class="form-grid">

                    <div class="form-group">

                        <label for="tanggal_pinjam">
                            Tanggal Pinjam
                        </label>

                        <input
                            type="date"
                            name="tanggal_pinjam"
                            id="tanggal_pinjam"
                            value="{{ old('tanggal_pinjam', date('Y-m-d')) }}"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label for="batas_pengembalian">
                            Batas Pengembalian
                        </label>

                        <input
                            type="date"
                            name="batas_pengembalian"
                            id="batas_pengembalian"
                            value="{{ old('batas_pengembalian') }}"
                            required
                        >

                    </div>

                </div>

            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn-batal"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="btn-simpan"
                    {{ count($members) === 0 || count($books) === 0 ? 'disabled' : '' }}
                >
                    Simpan Peminjaman
                </button>

            </div>

        </form>

    </div>

</div>


{{-- =================================
     MODAL DETAIL PEMINJAMAN
================================= --}}

<div class="modal-overlay" id="modalDetailPeminjaman">

    <div class="modal-peminjaman">

        <div class="modal-header">

            <div>
                <h2>Detail Peminjaman</h2>
                <p>Informasi lengkap transaksi peminjaman buku.</p>
            </div>

            <button
                type="button"
                id="btnTutupDetailPeminjaman"
                class="btn-tutup-modal"
            >
                &times;
            </button>

        </div>

        <div class="form-peminjaman-content">

            <div class="form-group">
                <label>ID Peminjaman</label>
                <input type="text" id="detailIdPeminjaman" readonly>
            </div>

            <div class="form-group">
                <label>Nama Anggota</label>
                <input type="text" id="detailNamaAnggota" readonly>
            </div>

            <div class="form-group">
                <label>ID Anggota</label>
                <input type="text" id="detailIdAnggota" readonly>
            </div>

            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" id="detailJudulBuku" readonly>
            </div>

            <div class="form-group">
                <label>ID Buku</label>
                <input type="text" id="detailIdBuku" readonly>
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>Tanggal Pinjam</label>
                    <input type="text" id="detailTanggalPinjam" readonly>
                </div>

                <div class="form-group">
                    <label>Batas Pengembalian</label>
                    <input type="text" id="detailBatasPengembalian" readonly>
                </div>

            </div>

            <div class="form-group">
                <label>Status Peminjaman</label>
                <input type="text" id="detailStatusPeminjaman" readonly>
            </div>

        </div>

        <div class="modal-footer">

            <button
                type="button"
                class="btn-batal"
                id="btnTutupDetailBawah"
            >
                Tutup
            </button>

        </div>

    </div>

</div>

@endsection