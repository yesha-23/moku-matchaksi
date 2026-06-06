@extends('layouts.app')
@section('title', 'Admin Dashboard – MOKU')

@section('content')
<section class="admin-section">
    <div class="admin-header">
        <div>
            <h1 class="admin-title">Admin Dashboard</h1>
            <p style="color: var(--text-muted); font-size: 14px;">Selamat datang, {{ auth()->user()->name }}</p>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">📦</div>
            <div class="stat-info">
                <p class="stat-label">Total Produk</p>
                <h3 class="stat-value">{{ \App\Models\Product::count() }}</h3>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🏷️</div>
            <div class="stat-info">
                <p class="stat-label">Total Kategori</p>
                <h3 class="stat-value">{{ \App\Models\Category::count() }}</h3>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div class="stat-info">
                <p class="stat-label">Total User</p>
                <h3 class="stat-value">{{ \App\Models\User::where('role', 'user')->count() }}</h3>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🛒</div>
            <div class="stat-info">
                <p class="stat-label">Total Pesanan</p>
                <h3 class="stat-value">{{ \App\Models\Order::count() }}</h3>
            </div>
        </div>
    </div>

    {{-- MENU --}}
    <h2 style="font-family: var(--font-display); color: var(--matcha-dark); margin: 2rem 0 1rem; font-size: 1.5rem;">Kelola</h2>
    <div class="admin-grid">
        <a href="{{ route('admin.products.index') }}" class="admin-card">
            <div class="admin-card-icon">📦</div>
            <h3>Produk</h3>
            <p>Kelola semua produk MOKU</p>
        </a>
        <a href="{{ route('admin.categories.index') }}" class="admin-card">
            <div class="admin-card-icon">🏷️</div>
            <h3>Kategori</h3>
            <p>Kelola kategori produk</p>
        </a>
        <a href="{{ route('admin.orders.index') }}" class="admin-card">
            <div class="admin-card-icon">🛒</div>
            <h3>Pesanan</h3>
            <p>Kelola semua pesanan</p>
        </a>
    </div>

    {{-- PRODUK TERBARU --}}
    <h2 style="font-family: var(--font-display); color: var(--matcha-dark); margin: 2.5rem 0 1rem; font-size: 1.5rem;">Produk Terbaru</h2>
    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                @foreach(\App\Models\Product::with('category')->latest()->take(5)->get() as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>{{ $product->stock }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection