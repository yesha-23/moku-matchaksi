@extends('layouts.app')
@section('title', 'Pesanan Saya – MOKU Matcha')

@section('content')
<section class="orders-section">
    <div class="orders-header">
        <h1 class="orders-title">Pesanan Saya</h1>
        <a href="{{ route('dashboard') }}" class="btn-outline">← Kembali</a>
    </div>

    @if(session('success'))
        <div class="flash flash-success">{{ session('success') }}</div>
    @endif

    @if($orders->count() > 0)
        <div class="orders-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td>#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                        <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td>
                            <span class="order-status order-{{ $order->status }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('orders.show', $order) }}" class="btn-edit">Detail</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper">
            {{ $orders->links() }}
        </div>
    @else
        <div class="cart-empty">
            <div class="cart-empty-icon">📦</div>
            <h3>Belum Ada Pesanan</h3>
            <p>Kamu belum pernah melakukan pesanan.</p>
            <a href="{{ route('catalog') }}" class="btn-primary">Mulai Belanja</a>
        </div>
    @endif
</section>
@endsection