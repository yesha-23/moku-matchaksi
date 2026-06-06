@extends('layouts.app')
@section('title', 'Katalog – MOKU Matcha')

@section('content')

<section class="catalog-section">
    <div class="catalog-header">
        <h1 class="catalog-title">Katalog Produk</h1>
        <p>Temukan matcha terbaik untuk kebutuhanmu</p>
    </div>

    {{-- Filter & Search --}}
    <div class="catalog-filter">
        <form method="GET" action="{{ route('catalog') }}" class="filter-form">
            <input type="text" name="search" placeholder="Cari produk..."
                   value="{{ request('search') }}" class="filter-input">

            <select name="category" class="filter-select">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>

            <select name="sort" class="filter-select">
                <option value="">Urutkan</option>
                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
            </select>

            <button type="submit" class="btn-primary">Cari</button>
            <a href="{{ route('catalog') }}" class="btn-outline">Reset</a>
        </form>
    </div>

    {{-- Products Grid --}}
    <div class="product-grid">
        @forelse($products as $product)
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
            <p class="empty-text">Produk tidak ditemukan.</p>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="pagination-wrapper">
        {{ $products->withQueryString()->links() }}
    </div>

</section>

@endsection