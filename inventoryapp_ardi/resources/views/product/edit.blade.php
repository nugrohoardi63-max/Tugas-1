@extends('layouts.app')

@section('title', 'Ubah Produk - Aplikasi Inventaris')

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <h1 class="card-title">Ubah Produk</h1>
                <p class="card-subtitle">Perbarui informasi untuk produk <strong>{{ $product->name }}</strong>.</p>
            </div>
            <a href="{{ route('product.index') }}" class="btn btn-secondary">&larr; Kembali</a>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Terjadi kesalahan validasi:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="name">Nama Produk <span class="required">*</span></label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $product->name) }}"
                        placeholder="Masukkan nama produk"
                        class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                        required
                    >
                    @error('name')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="category_id">Kategori <span class="required">*</span></label>
                    <select
                        id="category_id"
                        name="category_id"
                        class="{{ $errors->has('category_id') ? 'is-invalid' : '' }}"
                        required
                    >
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) old('category_id', $product->category_id) === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="price">Harga (Rp) <span class="required">*</span></label>
                    <input
                        type="number"
                        id="price"
                        name="price"
                        min="0"
                        value="{{ old('price', $product->price) }}"
                        class="{{ $errors->has('price') ? 'is-invalid' : '' }}"
                        required
                    >
                    @error('price')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="stock">Stok <span class="required">*</span></label>
                    <input
                        type="number"
                        id="stock"
                        name="stock"
                        min="0"
                        value="{{ old('stock', $product->stock) }}"
                        class="{{ $errors->has('stock') ? 'is-invalid' : '' }}"
                        required
                    >
                    @error('stock')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="image">Ganti Gambar Produk (Opsional)</label>
                @if ($product->image)
                    <div style="margin-bottom: 12px;">
                        <img
                            src="{{ asset('storage/'.$product->image) }}"
                            alt="{{ $product->name }}"
                            style="max-width: 180px; border-radius: 10px; border: 1px solid #e2e8f0;"
                        >
                    </div>
                @endif
                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                    class="{{ $errors->has('image') ? 'is-invalid' : '' }}"
                >
                <div style="font-size: 0.8rem; color: #718096; margin-top: 4px;">
                    Biarkan kosong jika tidak ingin mengganti gambar. Format: JPG, JPEG, PNG, WEBP (maks. 2 MB).
                </div>
                @error('image')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi Produk <span class="required">*</span></label>
                <textarea
                    id="description"
                    name="description"
                    class="{{ $errors->has('description') ? 'is-invalid' : '' }}"
                    required
                >{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('product.show', $product->id) }}" class="btn btn-info">Lihat Rincian</a>
                <a href="{{ route('product.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
