@extends('layouts.app')
@section('title', 'Tambah Kategori – MOKU Admin')

@section('content')
<section class="admin-section">
    <div class="admin-header">
        <h1 class="admin-title">Tambah Kategori</h1>
        <a href="{{ route('admin.categories.index') }}" class="btn-outline">← Kembali</a>
    </div>

    <div class="admin-form-wrapper">
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf

            <div class="form-group">
                <label for="name">Nama Kategori</label>
                <input type="text" id="name" name="name"
                       class="form-input @error('name') is-error @enderror"
                       value="{{ old('name') }}" required>
                @error('name')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description"
                          class="form-input @error('description') is-error @enderror"
                          rows="3">{{ old('description') }}</textarea>
                @error('description')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <button type="submit" class="btn-primary">Simpan Kategori</button>
        </form>
    </div>
</section>
@endsection