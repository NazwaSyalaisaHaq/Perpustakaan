@extends('layouts.app')

@section('page-title', 'Profil Administrator')

@section('content')
<div class="profile-container">

    <div class="profile-header">
        <h2>Profil Administrator</h2>
        <p>Informasi akun dan pengaturan keamanan administrator.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="profile-card">

        <div class="profile-identity">
            <div class="profile-avatar">A</div>
            <div>
                <h3>Administrator</h3>
                <p>Admin Perpustakaan</p>
            </div>
        </div>

        <div class="profile-information">
            <h3>Informasi Akun</h3>

            <div class="profile-field">
                <label>ID Administrator</label>
                <div>{{ $admin['id_admin'] }}</div>
            </div>

            <div class="profile-field">
                <label>Email</label>
                <div>{{ $admin['email'] }}</div>
            </div>
        </div>

    </div>

    <div class="profile-card password-card">

        <div class="password-heading">
            <h3>Ganti Password</h3>
            <p>Perbarui password akun untuk menjaga keamanan.</p>
        </div>

        <form action="{{ route('profil.password') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="profile-field">
                <label for="password_lama">Password Lama</label>
                <input
                    type="password"
                    id="password_lama"
                    name="password_lama"
                    placeholder="Masukkan password lama"
                    required
                >
                @error('password_lama')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="profile-field">
                <label for="password_baru">Password Baru</label>
                <input
                    type="password"
                    id="password_baru"
                    name="password_baru"
                    placeholder="Masukkan password baru"
                    required
                >
                @error('password_baru')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="profile-field">
                <label for="password_baru_confirmation">
                    Konfirmasi Password Baru
                </label>
                <input
                    type="password"
                    id="password_baru_confirmation"
                    name="password_baru_confirmation"
                    placeholder="Ulangi password baru"
                    required
                >
                @error('password_baru_confirmation')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="profile-submit">
                Simpan Password Baru
            </button>

        </form>
    </div>

</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/profil.css') }}">
@endpush