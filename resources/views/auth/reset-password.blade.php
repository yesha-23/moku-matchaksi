@extends('layouts.guest')
@section('title', 'Reset Password – MOKU Matcha')

@section('content')
<div class="auth-card">
    <a href="{{ route('landing') }}" class="auth-logo">MOKU</a>
    <h1 class="auth-title">Reset Password</h1>
    <p class="auth-subtitle">Masukkan password baru kamu</p>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   class="form-input @error('email') is-error @enderror"
                   value="{{ old('email', $request->email) }}"
                   required autocomplete="email" autofocus>
            @error('email')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password Baru</label>
            <input type="password" id="password" name="password"
                   class="form-input @error('password') is-error @enderror"
                   required autocomplete="new-password">
            <span class="form-hint">Minimal 8 karakter, huruf besar, kecil, dan angka</span>
            @error('password')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password Baru</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   class="form-input"
                   required autocomplete="new-password">
        </div>

        <button type="submit" class="btn-primary w-full">Reset Password</button>
    </form>
</div>
@endsection