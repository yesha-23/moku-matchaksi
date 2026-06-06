@extends('layouts.app')
@section('title', '404 – Halaman Tidak Ditemukan')

@section('content')
<section class="error-section">
    <div class="error-content">
        <div class="error-icon">🍵</div>
        <h1 class="error-code">404</h1>
        <h2 class="error-title">Halaman Tidak Ditemukan</h2>
        <p>Sepertinya halaman yang kamu cari sudah habis, seperti matcha kami di musim panen! 😄</p>
        <a href="{{ route('landing') }}" class="btn-primary">Kembali ke Home</a>
    </div>
</section>
@endsection