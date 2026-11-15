@extends('layouts.app')

@section('title', 'Data Pengembalian')
@section('page-title', 'Data Pengembalian')

@section('content')
<div class="pengembalian-page">

    {{-- HEADER --}}
    <div class="pengembalian-header">
        <div>
            <h1>Data Pengembalian</h1>
            <p>Kelola pencatatan pengembalian buku perpustakaan.</p>
        </div>

        <button
            type="button"
            class="btn-tambah-pengembalian"
            id="btnTambahPengembalian"
        >
            <i class="fas fa-plus"></i>
            Proses Pengembalian
        </button>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert-pengembalian alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-pengembalian alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($error)
        <div class="alert-pengembalian alert-error">
            {{ $error }}
        </div>
    @endif

    {{-- TABEL PENGEMBALIAN --}}
    <div class="pengembalian-container">

        <div class="pengembalian-toolbar">
            <div class="pengembalian-filter">
                <input
                    type="text"
                    id="searchPengembalian"
                    placeholder="Cari anggota atau judul buku..."
                >
            </div>

            <div class="jumlah-pengembalian">
                Total: {{ count($returns) }} pengembalian
            </div>
        </div>

        <div class="tabel-pengembalian-wrapper">
            <table class="tabel-pengembalian">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Anggota</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pengembalian</th>
                    </tr>
                </thead>

                <tbody id="tabelPengembalian">

                    @forelse($returns as $index => $return)
                        <tr class="baris-pengembalian">

                            <td>{{ $index + 1 }}</td>

                            <td>
                                {{ $return['nama_anggota'] ?? '-' }}
                            </td>

                            <td>
                                {{ $return['judul_buku'] ?? '-' }}
                            </td>

                            <td>
                                {{ !empty($return['tanggal_pengembalian'])
                                    ? \Carbon\Carbon::parse($return['tanggal_pengembalian'])
                                    ->timezone('Asia/Makassar')
                                    ->format('d-m-Y')
                                : '-' }}
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="4" class="data-kosong-pengembalian">
                                <i class="fas fa-undo-alt"></i>
                                <p>Belum ada data pengembalian.</p>
                                <small>
                                    Data pengembalian akan muncul setelah buku dikembalikan.
                                </small>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

    </div>

</div>

{{-- MODAL PROSES PENGEMBALIAN --}}
<div class="modal-overlay" id="modalPengembalian">

    <div class="modal-pengembalian">

        {{-- HEADER MODAL --}}
        <div class="modal-header">
            <div>
                <h3>Proses Pengembalian Buku</h3>
            </div>

            <button
                type="button"
                id="btnTutupPengembalian"
            >
                &times;
            </button>
        </div>

        {{-- FORM --}}
        <form
            action="{{ route('pengembalian.store') }}"
            method="POST"
        >
            @csrf

            <div class="form-group">
                <label for="id_peminjaman">
                    Pilih Peminjaman
                </label>

                <select
                    name="id_peminjaman"
                    id="id_peminjaman"
                    required
                >
                    <option value="">
                        -- Pilih Peminjaman --
                    </option>

                    @foreach($loans as $loan)
                        <option
                            value="{{ $loan['id_peminjaman'] }}"
                            {{ old('id_peminjaman') == $loan['id_peminjaman'] ? 'selected' : '' }}
                        >
                            {{ $loan['nama_anggota'] }}
                            - {{ $loan['judul_buku'] }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="form-group">
                <label for="tanggal_pengembalian">
                    Tanggal Pengembalian
                </label>

                <input
                    type="date"
                    name="tanggal_pengembalian"
                    id="tanggal_pengembalian"
                    value="{{ old('tanggal_pengembalian', date('Y-m-d')) }}"
                    required
                >
            </div>

            {{-- FOOTER MODAL --}}
            <div class="modal-actions">

                <button
                    type="button"
                    class="btn-batal"
                    id="btnBatalPengembalian"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="btn-simpan"
                    {{ count($loans) === 0 ? 'disabled' : '' }}
                >
                    Proses Pengembalian
                </button>

            </div>

        </form>

    </div>

</div>
@endsection