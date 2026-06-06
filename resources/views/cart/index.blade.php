@extends('layouts.app')
@section('title', 'Keranjang – MOKU Matcha')

@section('content')
<section class="cart-section">
    <div class="cart-header">
        <h1 class="cart-title">Keranjang Belanja</h1>
        <a href="{{ route('catalog') }}" class="btn-outline">← Lanjut Belanja</a>
    </div>

    @if(session('success'))
        <div class="flash flash-success">{{ session('success') }}</div>
    @endif

    @if(count($cart) > 0)
        <div class="cart-grid">
            <div class="cart-items">
                @foreach($cart as $id => $item)
                <div class="cart-item">
                    <div class="cart-item-image">
                        @if($item['image'])
                            <img src="{{ Storage::url($item['image']) }}" alt="{{ e($item['name']) }}">
                        @else
                            <div class="cart-img-placeholder">🍵</div>
                        @endif
                    </div>
                    <div class="cart-item-info">
                        <h3>{{ $item['name'] }}</h3>
                        <p class="cart-item-price">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                        <p class="cart-item-subtotal">Subtotal: Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</p>

                        {{-- Update Qty --}}
                        <form method="POST" action="{{ route('cart.update', $id) }}" class="cart-update-form">
                            @csrf
                            @method('PUT')
                            <div class="cart-qty-row">
                                <label>Jumlah:</label>
                                <input type="number" name="qty" value="{{ $item['qty'] }}"
                                       min="1" max="100" class="qty-input">
                                <button type="submit" class="btn-update">Update</button>
                            </div>
                            {{-- Catatan --}}
                            <div class="cart-note-row">
                                <label>Catatan:</label>
                                <input type="text" name="note" placeholder="Contoh: less ice, no sugar..."
                                       value="{{ $item['note'] ?? '' }}" class="note-input">
                            </div>
                        </form>
                    </div>
                    <form method="POST" action="{{ route('cart.destroy', $id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="cart-remove">Hapus</button>
                    </form>
                </div>
                @endforeach
            </div>

            <div class="cart-summary">
                <h3>Ringkasan Pesanan</h3>
                <div class="summary-row">
                    <span>Total Item</span>
                    <span>{{ collect($cart)->sum('qty') }}</span>
                </div>
                <div class="summary-row summary-total">
                    <span>Total Harga</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <a href="{{ route('checkout') }}" class="btn-primary w-full" style="text-align:center; margin-top:1rem;">
                    Checkout
                </a>
            </div>
        </div>
    @else
        <div class="cart-empty">
            <div class="cart-empty-icon">🛒</div>
            <h3>Keranjang Kosong</h3>
            <p>Belum ada produk di keranjangmu.</p>
            <a href="{{ route('catalog') }}" class="btn-primary">Mulai Belanja</a>
        </div>
    @endif
</section>
@endsection