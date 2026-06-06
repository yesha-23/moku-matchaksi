@extends('layouts.guest')
@section('title', 'Lupa Password – MOKU Matcha')

@section('content')
<div class="auth-card">
    <a href="{{ route('landing') }}" class="auth-logo">MOKU</a>
    <h1 class="auth-title">Lupa Password?</h1>
    <p class="auth-subtitle">Masukkan email kamu, kami akan kirimkan link reset password.</p>

    @if(session('status'))
        <div class="flash flash-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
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

        <button type="submit" class="btn-primary w-full">Kirim Link Reset</button>
    </form>

    <p class="auth-footer">
        Ingat password? <a href="{{ route('login') }}">Kembali masuk</a>
    </p>
</div>
@endsection