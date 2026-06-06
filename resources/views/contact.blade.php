@extends('layouts.app')
@section('title', 'Kontak – MOKU Matcha')

@section('content')

<section class="contact-section">
    <div class="contact-header">
        <span class="section-eyebrow">Hubungi Kami</span>
        <h1 class="contact-title">Ada yang Bisa<br><em>Kami Bantu?</em></h1>
    </div>

    <div class="contact-grid">
        <div class="contact-info">
            <div class="contact-item">
                <div class="contact-icon">📧</div>
                <div>
                    <h4>Email</h4>
                    <p>hello@moku.id</p>
                </div>
            </div>
            <div class="contact-item">
                <div class="contact-icon">📱</div>
                <div>
                    <h4>WhatsApp</h4>
                    <p>+62 812 3456 7890</p>
                </div>
            </div>
            <div class="contact-item">
                <div class="contact-icon">📍</div>
                <div>
                    <h4>Alamat</h4>
                    <p>Yogyakarta, Indonesia</p>
                </div>
            </div>
            <div class="contact-item">
                <div class="contact-icon">🕐</div>
                <div>
                    <h4>Jam Operasional</h4>
                    <p>Senin – Jumat, 09.00 – 17.00 WIB</p>
                </div>
            </div>
        </div>

        <div class="contact-form-wrapper">
            @if(session('success'))
                <div class="flash flash-success">{{ session('success') }}</div>
            @endif
            <form method="POST" action="{{ route('contact.send') }}" class="contact-form">
                @csrf
                <div class="form-group">
                    <label for="name">Nama</label>
                    <input type="text" id="name" name="name" 
                           class="form-input" value="{{ old('name') }}" required>
                    @error('name')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" 
                           class="form-input" value="{{ old('email') }}" required>
                    @error('email')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="message">Pesan</label>
                    <textarea id="message" name="message" 
                              class="form-input" rows="5" required>{{ old('message') }}</textarea>
                    @error('message')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn-primary w-full">Kirim Pesan</button>
            </form>
        </div>
    </div>
</section>

@endsection