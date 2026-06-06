@extends('layouts.guest')
@section('title', 'Daftar – MOKU Matcha')

@section('content')
<div class="auth-card">
    <a href="{{ route('landing') }}" class="auth-logo">MOKU</a>
    <h1 class="auth-title">Buat Akun Baru</h1>
    <p class="auth-subtitle">Bergabung dengan komunitas MOKU</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name"
                   class="form-input @error('name') is-error @enderror"
                   value="{{ old('name') }}"
                   required autocomplete="name" autofocus>
            @error('name')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   class="form-input @error('email') is-error @enderror"
                   value="{{ old('email') }}"
                   required autocomplete="email">
            @error('email')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   class="form-input @error('password') is-error @enderror"
                   required autocomplete="new-password">
            <span class="form-hint">Minimal 8 karakter, huruf besar, kecil, dan angka</span>
            @error('password')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   class="form-input"
                   required autocomplete="new-password">
        </div>

        <button type="submit" class="btn-primary w-full">Daftar Sekarang</button>
    </form>

    <p class="auth-footer">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
    </p>
</div>
@endsection