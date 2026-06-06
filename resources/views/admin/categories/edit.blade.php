@extends('layouts.app')
@section('title', 'Edit Kategori – MOKU Admin')

@section('content')
<section class="admin-section">
    <div class="admin-header">
        <h1 class="admin-title">Edit Kategori</h1>
        <a href="{{ route('admin.categories.index') }}" class="btn-outline">← Kembali</a>
    </div>

    <div class="admin-form-wrapper">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Kategori</label>
                <input type="text" id="name" name="name"
                       class="form-input @error('name') is-error @enderror"
                       value="{{ old('name', $category->name) }}" required>
                @error('name')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description"
                          class="form-input @error('description') is-error @enderror"
                          rows="3">{{ old('description', $category->description) }}</textarea>
                @error('description')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <button type="submit" class="btn-primary">Update Kategori</button>
        </form>
    </div>
</section>
@endsection