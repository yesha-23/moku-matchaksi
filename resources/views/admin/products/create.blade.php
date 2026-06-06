@extends('layouts.app')
@section('title', 'Tambah Produk – MOKU Admin')

@section('content')
<section class="admin-section">
    <div class="admin-header">
        <h1 class="admin-title">Tambah Produk</h1>
        <a href="{{ route('admin.products.index') }}" class="btn-outline">← Kembali</a>
    </div>

    <div class="admin-form-wrapper">
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="name">Nama Produk</label>
                <input type="text" id="name" name="name"
                       class="form-input @error('name') is-error @enderror"
                       value="{{ old('name') }}" required>
                @error('name')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="category_id">Kategori</label>
                <select id="category_id" name="category_id"
                        class="form-input @error('category_id') is-error @enderror" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="price">Harga (Rp)</label>
                    <input type="number" id="price" name="price"
                           class="form-input @error('price') is-error @enderror"
                           value="{{ old('price') }}" min="1000" required>
                    @error('price')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="stock">Stok</label>
                    <input type="number" id="stock" name="stock"
                           class="form-input @error('stock') is-error @enderror"
                           value="{{ old('stock', 0) }}" min="0" required>
                    @error('stock')<span class="form-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description"
                          class="form-input @error('description') is-error @enderror"
                          rows="4">{{ old('description') }}</textarea>
                @error('description')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="image">Gambar Produk</label>
                <input type="file" id="image" name="image"
                       class="form-input" accept="image/jpeg,image/png,image/webp">
                <span class="form-hint">Format: JPG, PNG, WEBP. Maks 2MB.</span>
                @error('image')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="is_featured" value="1"
                           {{ old('is_featured') ? 'checked' : '' }}>
                    Tampilkan sebagai Produk Unggulan
                </label>
            </div>

            <button type="submit" class="btn-primary">Simpan Produk</button>
        </form>
    </div>
</section>
@endsection