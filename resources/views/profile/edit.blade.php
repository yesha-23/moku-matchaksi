@extends('layouts.app')
@section('title', 'Profil – MOKU Matcha')

@section('content')
<section class="profile-section">
    <div class="profile-header">
        <h1 class="profile-title">Profil Saya</h1>
        <a href="{{ route('dashboard') }}" class="btn-outline">← Kembali</a>
    </div>

    @if(session('success'))
        <div class="flash flash-success">{{ session('success') }}</div>
    @endif

    <div class="profile-grid">
        {{-- Update Info --}}
        <div class="profile-card">
            <h3>Informasi Akun</h3>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')
                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name"
                           class="form-input @error('name') is-error @enderror"
                           value="{{ old('name', auth()->user()->name) }}" required>
                    @error('name')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"
                           class="form-input @error('email') is-error @enderror"
                           value="{{ old('email', auth()->user()->email) }}" required>
                    @error('email')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
            </form>
        </div>

        {{-- Update Password --}}
        <div class="profile-card">
            <h3>Ubah Password</h3>
            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="current_password">Password Saat Ini</label>
                    <input type="password" id="current_password" name="current_password"
                           class="form-input @error('current_password') is-error @enderror">
                    @error('current_password')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="new_password">Password Baru</label>
                    <input type="password" id="new_password" name="password"
                           class="form-input @error('password') is-error @enderror">
                    <span class="form-hint">Minimal 8 karakter, huruf besar, kecil, dan angka</span>
                    @error('password')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-input">
                </div>
                <button type="submit" class="btn-primary">Ubah Password</button>
            </form>
        </div>
    </div>
</section>
@endsection