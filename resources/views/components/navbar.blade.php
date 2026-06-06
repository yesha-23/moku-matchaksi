<nav class="navbar">
    <div class="navbar-container">
        <a href="{{ route('landing') }}" class="navbar-logo">MOKU</a>

        @auth
            @if(auth()->user()->role === 'admin')
                <div class="navbar-links">
                    <a href="{{ route('admin.dashboard') }}"
                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('admin.products.index') }}"
                       class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Produk</a>
                    <a href="{{ route('admin.categories.index') }}"
                       class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Kategori</a>
                    <a href="{{ route('admin.orders.index') }}"
                       class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">Pesanan</a>
                </div>
                <div class="navbar-auth">
                    <span class="nav-badge-admin">⚙ Admin</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-outline-sm">Keluar</button>
                    </form>
                </div>
            @else
                <div class="navbar-links">
                    <a href="{{ route('landing') }}"
                       class="nav-link {{ request()->routeIs('landing') ? 'active' : '' }}">Home</a>
                    <a href="{{ route('catalog') }}"
                       class="nav-link {{ request()->routeIs('catalog', 'product.*') ? 'active' : '' }}">Katalog</a>
                    <a href="{{ route('about') }}"
                       class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">Tentang</a>
                    <a href="{{ route('contact') }}"
                       class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Kontak</a>
                </div>
                <div class="navbar-auth">
                    <a href="{{ route('cart.index') }}" class="nav-link cart-nav">
                        🛒 Keranjang
                        @php $cartCount = collect(session('cart', []))->sum('qty'); @endphp
                        @if($cartCount > 0)
                            <span class="cart-badge">{{ $cartCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-outline-sm">Keluar</button>
                    </form>
                </div>
            @endif
        @else
            <div class="navbar-links">
                <a href="{{ route('landing') }}"
                   class="nav-link {{ request()->routeIs('landing') ? 'active' : '' }}">Home</a>
                <a href="{{ route('catalog') }}"
                   class="nav-link {{ request()->routeIs('catalog', 'product.*') ? 'active' : '' }}">Katalog</a>
                <a href="{{ route('about') }}"
                   class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">Tentang</a>
                <a href="{{ route('contact') }}"
                   class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Kontak</a>
            </div>
            <div class="navbar-auth">
                <a href="{{ route('login') }}" class="nav-link">Masuk</a>
                <a href="{{ route('register') }}" class="btn-primary-sm">Daftar</a>
            </div>
        @endauth
    </div>
</nav>