@extends('layouts.app')
@section('title', 'MOKU – Premium Japanese Matcha')

@section('content')

{{-- Hero Section --}}
<section class="hero">
    <div class="hero-content">
        <span class="hero-eyebrow">Premium Japanese Matcha</span>
        <h1 class="hero-title">Rasakan Ketenangan<br><em>dalam Setiap Tegukan</em></h1>
        <p class="hero-desc">Matcha pilihan langsung dari kebun teh Uji, Jepang. Diolah dengan cara tradisional untuk cita rasa terbaik.</p>
        <div class="hero-actions">
            <a href="{{ route('catalog') }}" class="btn-primary">Belanja Sekarang</a>
            <a href="{{ route('about') }}" class="btn-outline">Tentang Kami</a>
        </div>
    </div>
    <div class="hero-image">
        <div class="hero-circle"></div>
    </div>
</section>

{{-- Featured Products --}}
<section class="featured-section">
    <div class="section-header">
        <span class="section-eyebrow">Pilihan Terbaik</span>
        <h2 class="section-title">Produk Unggulan</h2>
    </div>
    <div class="product-grid">
        @forelse($featured as $product)
            <div class="product-card">
                <a href="{{ route('product.show', $product->slug) }}">
                    <div class="product-img-wrapper">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" alt="{{ e($product->name) }}" loading="lazy">
                        @else
                            <div class="product-img-placeholder">🍵</div>
                        @endif
                    </div>
                    <div class="product-info">
                        <span class="product-category">{{ $product->category->name }}</span>
                        <h3 class="product-name">{{ $product->name }}</h3>
                        <p class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                </a>
            </div>
        @empty
            <p class="empty-text">Belum ada produk unggulan.</p>
        @endforelse
    </div>
    <div class="section-cta">
        <a href="{{ route('catalog') }}" class="btn-outline">Lihat Semua Produk</a>
    </div>
</section>

{{-- Why MOKU --}}
<section class="why-section">
    <div class="section-header">
        <span class="section-eyebrow">Mengapa MOKU</span>
        <h2 class="section-title">Kualitas Tanpa Kompromi</h2>
    </div>
    <div class="why-grid">
        <div class="why-card">
            <div class="why-icon">🌿</div>
            <h3>100% Organik</h3>
            <p>Ditanam tanpa pestisida di kebun teh terpilih Uji, Kyoto.</p>
        </div>
        <div class="why-card">
            <div class="why-icon">✨</div>
            <h3>Ceremonial Grade</h3>
            <p>Kualitas tertinggi, dipanen hanya sekali setahun.</p>
        </div>
        <div class="why-card">
            <div class="why-icon">🚀</div>
            <h3>Pengiriman Cepat</h3>
            <p>Dikemas vakum dan dikirim dalam 1-2 hari kerja.</p>
        </div>
        <div class="why-card">
            <div class="why-icon">💚</div>
            <h3>Kaya Antioksidan</h3>
            <p>Mengandung EGCG tinggi untuk kesehatan optimal.</p>
        </div>
    </div>
</section>

@endsection