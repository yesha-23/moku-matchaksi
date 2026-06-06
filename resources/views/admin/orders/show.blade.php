@extends('layouts.app')
@section('title', 'Detail Pesanan – MOKU Admin')

@section('content')
<section class="admin-section">
    <div class="admin-header">
        <h1 class="admin-title">Detail Pesanan #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</h1>
        <a href="{{ route('admin.orders.index') }}" class="btn-outline">← Kembali</a>
    </div>

    @if(session('success'))
        <div class="flash flash-success">{{ session('success') }}</div>
    @endif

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

            <div style="margin-top:1rem; padding-top:1rem; border-top:1px solid var(--border);">
                <strong>Info Pelanggan</strong>
                <p style="margin-top:0.5rem; font-size:14px;">{{ $order->user->name }}</p>
                <p style="font-size:14px; color:var(--text-muted);">{{ $order->user->email }}</p>
                @if($order->address)
                    <p style="font-size:14px; margin-top:0.5rem;">📍 {{ $order->address }}</p>
                @endif
            </div>
        </div>

        <div class="order-summary-card">
            <h3>Ringkasan</h3>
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
                <span>Metode Bayar</span>
                <span style="text-transform:uppercase; font-weight:600;">{{ $order->payment_method ?? '-' }}</span>
            </div>
            <div class="summary-row">
                <span>Total Item</span>
                <span>{{ $order->items->sum('qty') }} item</span>
            </div>
            <div class="summary-row summary-total">
                <span>Total Harga</span>
                <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>

            <div style="margin-top:1.5rem; border-top:1px solid var(--border); padding-top:1.5rem;">
                <h3 style="margin-bottom:1rem;">Update Status</h3>
                <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <select name="status" class="form-input">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-primary w-full" style="margin-top:0.75rem;">Update Status</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection