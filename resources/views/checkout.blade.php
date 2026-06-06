@extends('layouts.app')
@section('title', 'Checkout – MOKU Matcha')

@section('content')
<section class="checkout-section">
    <div class="checkout-header">
        <h1 class="checkout-title">Checkout</h1>
        <a href="{{ route('cart.index') }}" class="btn-outline">← Kembali ke Keranjang</a>
    </div>

    <div class="checkout-grid">
        {{-- Form Checkout --}}
        <div class="checkout-form-card">
            <h3>Informasi Pengiriman</h3>
            <form method="POST" action="{{ route('checkout.process') }}">
                @csrf

                <div class="form-group">
                    <label>Nama Penerima</label>
                    <input type="text" class="form-input" value="{{ auth()->user()->name }}" disabled>
                </div>

                <div class="form-group">
                    <label for="address">Alamat Lengkap</label>
                    <textarea id="address" name="address"
                              class="form-input @error('address') is-error @enderror"
                              rows="3" required placeholder="Jl. Contoh No. 123, Kota...">{{ old('address') }}</textarea>
                    @error('address')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="payment_method">Metode Pembayaran</label>
                    <select id="payment_method" name="payment_method"
                            class="form-input @error('payment_method') is-error @enderror" required>
                        <option value="">Pilih Metode</option>
                        <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>
                            Transfer Bank
                        </option>
                        <option value="qris" {{ old('payment_method') == 'qris' ? 'selected' : '' }}>
                            QRIS
                        </option>
                        <option value="cod" {{ old('payment_method') == 'cod' ? 'selected' : '' }}>
                            COD (Bayar di Tempat)
                        </option>
                    </select>
                    @error('payment_method')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <button type="submit" class="btn-primary w-full">Buat Pesanan</button>
            </form>
        </div>

        {{-- Ringkasan --}}
        <div class="checkout-summary-card">
            <h3>Ringkasan Pesanan</h3>
            @foreach($cart as $id => $item)
            <div class="checkout-item">
                <div class="checkout-item-info">
                    <p class="checkout-item-name">{{ $item['name'] }}</p>
                    @if(!empty($item['note']))
                        <p class="checkout-item-note">📝 {{ $item['note'] }}</p>
                    @endif
                    <p class="checkout-item-qty">x{{ $item['qty'] }}</p>
                </div>
                <p class="checkout-item-price">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</p>
            </div>
            @endforeach

            <div class="checkout-total">
                <span>Total</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</section>
@endsection