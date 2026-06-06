@extends('layouts.app')
@section('title', 'Kelola Produk – MOKU Admin')

@section('content')
<section class="admin-section">
    <div class="admin-header">
        <h1 class="admin-title">Kelola Produk</h1>
        <div style="display:flex; gap:1rem;">
            <a href="{{ route('admin.dashboard') }}" class="btn-outline">← Kembali</a>
            <a href="{{ route('admin.products.create') }}" class="btn-primary">+ Tambah Produk</a>
        </div>
    </div>

    @if(session('success'))
        <div class="flash flash-success">{{ session('success') }}</div>
    @endif

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Featured</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $i => $product)
                <tr>
                    <td>{{ $products->firstItem() + $i }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        @if($product->is_featured)
                            <span class="badge-yes">✓</span>
                        @else
                            <span class="badge-no">✗</span>
                        @endif
                    </td>
                    <td class="action-buttons">
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn-edit">Edit</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                              onsubmit="return confirm('Hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center; color: var(--text-muted);">Belum ada produk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        {{ $products->links() }}
    </div>
</section>
@endsection