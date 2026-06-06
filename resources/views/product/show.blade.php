@extends('layouts.app')
@section('title', $product->name . ' – MOKU Matcha')

@section('content')

<section class="product-detail-section">
    <div class="product-detail-grid">
        
        {{-- Gambar Produk --}}
        <div class="product-detail-image">
            @if($product->image)
                <img src="{{ Storage::url($product->image) }}" alt="{{ e($product->name) }}">
            @else
                <div class="product-detail-placeholder">🍵</div>
            @endif
        </div>

        {{-- Info Produk --}}
        <div class="product-detail-info">
            <span class="product-category">{{ $product->category->name }}</span>
            <h1 class="product-detail-name">{{ $product->name }}</h1>
            <p class="product-detail-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <p class="product-detail-desc">{{ $product->description }}</p>

            <div class="product-detail-stock">
                @if($product->stock > 0)
                    <span class="stock-badge stock-available">✓ Tersedia</span>
                @else
                    <span class="stock-badge stock-empty">✗ Habis</span>
                @endif
            </div>

            @auth
                @if($product->stock > 0)
                    <form method="POST" action="{{ route('cart.store') }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div class="qty-wrapper">
                            <label>Jumlah:</label>
                            <input type="number" name="qty" value="1" min="1" max="{{ $product->stock }}" class="qty-input">
                        </div>
                        <button type="submit" class="btn-primary w-full">Tambah ke Keranjang</button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn-primary w-full" style="text-align:center;">
                    Masuk untuk Membeli
                </a>
            @endauth
        </div>
    </div>

    {{-- Back Button --}}
    <div style="margin-top: 2rem;">
        <a href="{{ route('catalog') }}" class="btn-outline">← Kembali ke Katalog</a>
    </div>
</section>

@endsection