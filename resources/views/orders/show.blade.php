@extends('layouts.app')
@section('title', 'Detail Pesanan – MOKU Matcha')

@section('content')
<section class="orders-section">
    <div class="orders-header">
        <h1 class="orders-title">Detail Pesanan #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</h1>
        <a href="{{ route('orders.index') }}" class="btn-outline">← Kembali</a>
    </div>

    <div class="order-detail-grid">
        <div class="order-items-card">
            <h3>Item Pesanan</h3>
            @foreach($order->items as $item)
            <div class="order-item">
                <div class="order-item-image">
                    @if($item->product->image)
                        <img src="{{ Storage::url($item->product->image) }}" alt="{{ e($item->product->name) }}">
                    @else
                        <div class="cart-img-placeholder">🍵</div>
                    @endif
                </div>
                <div class="order-item-info">
                    <h4>{{ $item->product->name }}</h4>
                    <p>Rp {{ number_format($item->price, 0, ',', '.') }} x {{ $item->qty }}</p>
                    <p class="order-item-subtotal">Rp {{ number_format($item->price * $item->qty, 0, ',', '.') }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <div class="order-summary-card">
            <h3>Info Pesanan</h3>
            <div class="summary-row">
                <span>No. Pesanan</span>
                <span>#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="summary-row">
                <span>Tanggal</span>
                <span>{{ $order->created_at->format('d M Y H:i') }}</span>
            </div>
            <div class="summary-row">
                <span>Status</span>
                <span class="order-status order-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
            </div>
            <div class="summary-row">
                <span>Alamat</span>
                <span>{{ $order->address ?? '-' }}</span>
            </div>
            <div class="summary-row summary-total">
                <span>Total</span>
                <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</section>
@endsection