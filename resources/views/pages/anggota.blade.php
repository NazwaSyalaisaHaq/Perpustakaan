@extends('layouts.app')

@section('title', 'Data Anggota')
@section('page-title', 'Data Anggota')

@section('content')

<div class="anggota-page">

    {{-- HEADER HALAMAN --}}
    <div class="anggota-header">
        <div>
            <h1>Data Anggota</h1>
            <p>Kelola informasi dan status keanggotaan perpustakaan.</p>
        </div>

        <button type="button" class="btn-tambah-anggota" id="btnTambahAnggota">
            <i class="fa-solid fa-plus"></i>
            Tambah Anggota Baru
        </button>
    </div>

    {{-- NOTIFIKASI DI BAWAH HEADER --}}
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

    {{-- DAFTAR ANGGOTA --}}
    <div class="anggota-container">

        {{-- PENCARIAN DAN FILTER --}}
        <div class="anggota-toolbar">
            <div class="anggota-filter">
                <input
                    type="text"
                    id="searchAnggota"
                    placeholder="Cari nama, email, atau nomor HP..."
                >

                <select id="filterStatus">
                    <option value="">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>

            <div class="jumlah-anggota">
                {{ collect($members)->filter(fn ($member) => !empty($member['id_anggota']))->count() }}
                anggota ditampilkan
            </div>
        </div>

        {{-- TABEL ANGGOTA --}}
        <div class="tabel-anggota-wrapper">
            <table class="tabel-anggota" id="tabelAnggota">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Anggota</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse(collect($members)->filter(fn ($member) => !empty($member['id_anggota'])) as $member)

                        <tr class="baris-anggota">

                            {{-- NOMOR URUT --}}
                            <td>{{ $loop->iteration }}</td>

                            {{-- NAMA ANGGOTA --}}
                            <td>
                                <div class="info-anggota">
                                    <div class="ikon-anggota">
                                        <i class="fa-solid fa-user"></i>
                                    </div>

                                    <strong>
                                        {{ $member['nama_anggota'] ?? '-' }}
                                    </strong>
                                </div>
                            </td>

                            {{-- EMAIL --}}
                            <td>{{ $member['email'] ?? '-' }}</td>

                            {{-- NOMOR HP --}}
                            <td>{{ $member['no_hp'] ?? '-' }}</td>

                            {{-- ALAMAT --}}
                            <td class="kolom-alamat">
                                {{ $member['alamat'] ?? '-' }}
                            </td>

                            <td>
                                {{ !empty($member['tanggal_daftar'])
                                    ? \Carbon\Carbon::parse($member['tanggal_daftar'])
                                    ->timezone('Asia/Makassar')
                                    ->format('d-m-Y')
                                : '-' }}
                            </td>

                            {{-- STATUS --}}
                            <td>
                                @if(($member['status'] ?? '') === 'Aktif')
                                    <span class="status-anggota aktif">
                                        Aktif
                                    </span>
                                @else
                                    <span class="status-anggota nonaktif">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td>
                                <div class="aksi-anggota">

                                    {{-- DETAIL --}}
                                    <button
                                        type="button"
                                        class="btn-detail-anggota"
                                        title="Lihat detail"
                                        data-id="{{ $member['id_anggota'] }}"
                                        data-nama="{{ $member['nama_anggota'] ?? '' }}"
                                        data-email="{{ $member['email'] ?? '' }}"
                                        data-hp="{{ $member['no_hp'] ?? '' }}"
                                        data-alamat="{{ $member['alamat'] ?? '' }}"
                                        data-tanggal="{{ !empty($member['tanggal_daftar'])
                                                        ? \Carbon\Carbon::parse($member['tanggal_daftar'])
                                                        ->timezone('Asia/Makassar')
                                                        ->format('d-m-Y')
                                                    : '-' }}"
                                        data-status="{{ $member['status'] ?? '' }}"
                                    >
                                        <i class="fa-solid fa-eye"></i>
                                    </button>

                                    {{-- EDIT --}}
                                    <button
                                        type="button"
                                        class="btn-edit-anggota"
                                        title="Edit anggota"
                                        data-id="{{ $member['id_anggota'] }}"
                                        data-nama="{{ $member['nama_anggota'] ?? '' }}"
                                        data-email="{{ $member['email'] ?? '' }}"
                                        data-hp="{{ $member['no_hp'] ?? '' }}"
                                        data-alamat="{{ $member['alamat'] ?? '' }}"
                                        data-tanggal="{{ $member['tanggal_daftar'] ?? '' }}"
                                        data-status="{{ $member['status'] ?? '' }}"
                                    >
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>

                                    {{-- HAPUS --}}
                                    <form
                                        action="{{ route('anggota.destroy', ['id_anggota' => $member['id_anggota']]) }}"
                                        method="POST"
                                        class="form-hapus-anggota"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus anggota ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn-hapus-anggota"
                                            title="Hapus anggota"
                                        >
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="data-kosong-anggota">
                                <div>
                                    <i class="fa-solid fa-users"></i>
                                    <p>Belum ada data anggota.</p>
                                    <small>Silakan tambahkan anggota baru.</small>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- FOOTER --}}
        <div class="anggota-footer">
            <span>
                Menampilkan
                {{ collect($members)->filter(fn ($member) => !empty($member['id_anggota']))->count() }}
                data anggota
            </span>
        </div>

    </div>
</div>


{{-- =========================================
     MODAL TAMBAH DAN EDIT ANGGOTA
========================================= --}}
<div class="modal-overlay" id="modalAnggota">

    <div class="modal-anggota">

        <div class="modal-header">
            <div>
                <h2 id="judulModalAnggota">Tambah Anggota Baru</h2>
                <p>Lengkapi informasi anggota perpustakaan.</p>
            </div>

            <button
                type="button"
                class="btn-tutup-modal"
                id="btnTutupModalAnggota"
            >
                &times;
            </button>
        </div>

        <form
            id="formAnggota"
            method="POST"
            action="{{ route('anggota.store') }}"
            data-store-url="{{ route('anggota.store') }}"
            data-update-url="{{ url('/anggota') }}"
        >
            @csrf

            {{-- ID INTERNAL --}}
            <input
                type="hidden"
                id="id_anggota"
                name="id_anggota"
            >

            {{-- NAMA --}}
            <div class="form-group full-width">
                <label for="nama_anggota">Nama Lengkap</label>
                <input
                    type="text"
                    id="nama_anggota"
                    name="nama_anggota"
                    placeholder="Masukkan nama lengkap"
                    maxlength="255"
                    required
                >
            </div>

            {{-- EMAIL DAN NO HP --}}
            <div class="form-grid">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="contoh@email.com"
                        maxlength="255"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="no_hp">Nomor HP</label>
                    <input
                        type="tel"
                        id="no_hp"
                        name="no_hp"
                        placeholder="08xxxxxxxxxx"
                        maxlength="20"
                        required
                    >
                </div>
            </div>

            {{-- ALAMAT --}}
            <div class="form-group full-width">
                <label for="alamat">Alamat</label>
                <textarea
                    id="alamat"
                    name="alamat"
                    placeholder="Masukkan alamat lengkap"
                    maxlength="500"
                    rows="3"
                    required
                ></textarea>
            </div>

            {{-- TANGGAL DAN STATUS --}}
            <div class="form-grid">
                <div class="form-group">
                    <label for="tanggal_daftar">Tanggal Daftar</label>
                    <input
                        type="date"
                        id="tanggal_daftar"
                        name="tanggal_daftar"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="status">Status Anggota</label>
                    <select id="status" name="status" required>
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>

            {{-- FOOTER MODAL --}}
            <div class="modal-footer">
                <button
                    type="button"
                    class="btn-batal"
                    id="btnBatalAnggota"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="btn-simpan"
                    id="btnSimpanAnggota"
                >
                    Simpan
                </button>
            </div>
        </form>

    </div>
</div>


{{-- =========================================
     MODAL DETAIL ANGGOTA
========================================= --}}
<div class="modal-overlay" id="modalDetailAnggota">

    <div class="modal-anggota">

        <div class="modal-header">
            <div>
                <h2>Detail Anggota</h2>
                <p>Informasi lengkap anggota perpustakaan.</p>
            </div>

            <button
                type="button"
                class="btn-tutup-modal"
                id="btnTutupDetailAnggota"
            >
                &times;
            </button>
        </div>

        <div class="detail-anggota-content">

            <div class="detail-anggota-item">
                <span>Nama Lengkap</span>
                <strong id="detailNamaAnggota"></strong>
            </div>

            <div class="detail-anggota-item">
                <span>Email</span>
                <strong id="detailEmailAnggota"></strong>
            </div>

            <div class="detail-anggota-item">
                <span>Nomor HP</span>
                <strong id="detailHpAnggota"></strong>
            </div>

            <div class="detail-anggota-item">
                <span>Alamat</span>
                <strong id="detailAlamatAnggota"></strong>
            </div>

            <div class="detail-anggota-item">
                <span>Tanggal Daftar</span>
                <strong id="detailTanggalAnggota"></strong>
            </div>

            <div class="detail-anggota-item">
                <span>Status</span>
                <strong id="detailStatusAnggota"></strong>
            </div>

        </div>
    </div>
</div>

@endsection