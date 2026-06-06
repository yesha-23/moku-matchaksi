<footer class="footer">
    <div class="footer-container">
        <div class="footer-brand">
            <h3 class="footer-logo">MOKU</h3>
            <p>Premium Japanese Matcha<br>langsung dari kebun teh Uji, Jepang.</p>
        </div>
        <div class="footer-links">
            <h4>Navigasi</h4>
            <a href="{{ route('landing') }}">Home</a>
            <a href="{{ route('catalog') }}">Katalog</a>
            <a href="{{ route('about') }}">Tentang</a>
            <a href="{{ route('contact') }}">Kontak</a>
        </div>
        <div class="footer-links">
            <h4>Akun</h4>
            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
        <div class="footer-links">
            <h4>Kontak</h4>
            <p>hello@moku.id</p>
            <p>Instagram: @moku.matcha</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; {{ date('Y') }} MOKU Matcha. All rights reserved - Yesha (72230624).</p>
    </div>
</footer>