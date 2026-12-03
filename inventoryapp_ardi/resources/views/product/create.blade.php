@extends('layouts.app')

@section('title', 'Tambah Produk - Aplikasi Inventaris')

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <h1 class="card-title">Tambah Produk Baru</h1>
                <p class="card-subtitle">Lengkapi rincian produk beserta gambar yang akan diunggah.</p>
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

        @if ($categories->isEmpty())
            <div class="alert alert-error">
                Belum ada kategori tersedia. Silakan <a href="{{ route('category.create') }}" style="color: inherit; font-weight: 700;">buat kategori terlebih dahulu</a> sebelum menambahkan produk.
            </div>
        @endif

        <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="name">Nama Produk <span class="required">*</span></label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Laptop Kerja Pro"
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
                            <option value="{{ $category->id }}" {{ (string) old('category_id', $selectedCategoryId) === (string) $category->id ? 'selected' : '' }}>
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
                        value="{{ old('price') }}"
                        placeholder="Contoh: 1500000"
                        class="{{ $errors->has('price') ? 'is-invalid' : '' }}"
                        required
                    >
                    @error('price')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="stock">Stok Awal <span class="required">*</span></label>
                    <input
                        type="number"
                        id="stock"
                        name="stock"
                        min="0"
                        value="{{ old('stock', 0) }}"
                        placeholder="Contoh: 10"
                        class="{{ $errors->has('stock') ? 'is-invalid' : '' }}"
                        required
                    >
                    @error('stock')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="image">Gambar Produk <span class="required">*</span></label>
                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                    class="{{ $errors->has('image') ? 'is-invalid' : '' }}"
                    required
                >
                <div style="font-size: 0.8rem; color: #718096; margin-top: 4px;">
                    Format yang didukung: JPG, JPEG, PNG, WEBP. Maksimal ukuran berkas 2 MB.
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
                    placeholder="Tuliskan spesifikasi atau deskripsi lengkap produk..."
                    class="{{ $errors->has('description') ? 'is-invalid' : '' }}"
                    required
                >{{ old('description') }}</textarea>
                @error('description')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Produk</button>
                <a href="{{ route('product.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
