@extends('layouts.guest')
@section('title', 'Masuk – MOKU Matcha')

@section('content')
<div class="auth-card">
    <a href="{{ route('landing') }}" class="auth-logo">MOKU</a>
    <h1 class="auth-title">Selamat Datang Kembali</h1>
    <p class="auth-subtitle">Masuk ke akun MOKU kamu</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   class="form-input @error('email') is-error @enderror"
                   value="{{ old('email') }}"
                   required autocomplete="email" autofocus>
            @error('email')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   class="form-input @error('password') is-error @enderror"
                   required autocomplete="current-password">
            @error('password')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="remember-row">
            <label class="remember-label">
                <input type="checkbox" name="remember"> Ingat saya
            </label>
            @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="forgot-link">Lupa password?</a>
            @endif
        </div>

        <button type="submit" class="btn-primary w-full">Masuk</button>
    </form>

    <p class="auth-footer">
        Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
    </p>
</div>
@endsection