@extends('layouts.app')
@section('title', 'Beranda – MOKU Matcha')

@section('content')

<section class="dashboard-section">
    <div class="dashboard-header">
        <span class="section-eyebrow">Selamat Datang</span>
        <h1 class="dashboard-title">Halo, {{ auth()->user()->name }}! 👋</h1>
        <p>Temukan matcha terbaik untuk harimu.</p>
    </div>

    <div class="dashboard-grid">
        <a href="{{ route('catalog') }}" class="dashboard-card">
            <div class="dashboard-icon">🛒</div>
            <h3>Katalog</h3>
            <p>Jelajahi semua produk MOKU</p>
        </a>
        <a href="{{ route('orders.index') }}" class="dashboard-card">
            <div class="dashboard-icon">📦</div>
            <h3>Pesanan Saya</h3>
            <p>Lihat status pesananmu</p>
        </a>
        <a href="{{ route('profile.edit') }}" class="dashboard-card">
            <div class="dashboard-icon">👤</div>
            <h3>Profil</h3>
            <p>Edit data akunmu</p>
        </a>
    </div>
</section>

@endsection