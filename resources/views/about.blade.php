@extends('layouts.app')
@section('title', 'Tentang Kami – MOKU Matcha')

@section('content')

<section class="about-hero">
    <div class="about-hero-content">
        <span class="section-eyebrow">Tentang Kami</span>
        <h1 class="about-title">Kisah di Balik<br><em>Secangkir MOKU</em></h1>
        <p>Kami percaya bahwa matcha bukan sekadar minuman — ia adalah ritual, ketenangan, dan koneksi dengan alam.</p>
    </div>
</section>

<section class="about-story">
    <div class="about-story-grid">
        <div class="about-story-image">
            <div class="about-img-placeholder">🍃</div>
        </div>
        <div class="about-story-content">
            <span class="section-eyebrow">Cerita Kami</span>
            <h2>Berawal dari Kecintaan<br>pada Matcha</h2>
            <p>MOKU lahir dari perjalanan panjang ke Uji, Kyoto — tempat matcha terbaik dunia ditanam. Kami jatuh cinta pada prosesnya: dari petani yang merawat dengan tangan, hingga penggilingan lambat dengan batu granit tradisional.</p>
            <p>Sejak 2020, kami hadir untuk membawa pengalaman itu ke Indonesia — agar siapa pun bisa merasakan ketenangan dalam secangkir matcha berkualitas.</p>
        </div>
    </div>
</section>

<section class="about-values">
    <div class="section-header">
        <span class="section-eyebrow">Nilai Kami</span>
        <h2 class="section-title">Yang Kami Pegang Teguh</h2>
    </div>
    <div class="values-grid">
        <div class="value-card">
            <div class="value-icon">🌱</div>
            <h3>Keberlanjutan</h3>
            <p>Bermitra dengan petani lokal Jepang yang menerapkan praktik pertanian berkelanjutan.</p>
        </div>
        <div class="value-card">
            <div class="value-icon">🎯</div>
            <h3>Kualitas</h3>
            <p>Setiap batch diuji ketat sebelum sampai ke tanganmu.</p>
        </div>
        <div class="value-card">
            <div class="value-icon">🤝</div>
            <h3>Kejujuran</h3>
            <p>Transparan soal asal-usul, proses, dan kandungan produk kami.</p>
        </div>
    </div>
</section>

@endsection