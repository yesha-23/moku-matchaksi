@extends('layouts.app')
@section('title', '403 – Akses Ditolak')

@section('content')
<section class="error-section">
    <div class="error-content">
        <div class="error-icon">🔒</div>
        <h1 class="error-code">403</h1>
        <h2 class="error-title">Akses Ditolak</h2>
        <p>Kamu tidak memiliki izin untuk mengakses halaman ini.</p>
        <a href="{{ route('landing') }}" class="btn-primary">Kembali ke Home</a>
    </div>
</section>
@endsection