@extends('layouts.app')

@section('title', 'Buat Transaksi - Aplikasi Inventaris')

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <h1 class="card-title">Buat Transaksi Baru</h1>
                <p class="card-subtitle">Catat produk masuk atau produk keluar. Stok produk akan diperbarui otomatis.</p>
            </div>
            <a href="{{ route('transaction.index') }}" class="btn btn-secondary">&larr; Kembali</a>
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

        @if ($products->isEmpty())
            <div class="alert alert-error">
                Belum ada produk tersedia untuk dilakukan transaksi.
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('product.create') }}" style="color: inherit; font-weight: 700;">Tambah produk terlebih dahulu</a>.
                @endif
            </div>
        @endif

        <form action="{{ route('transaction.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="product_id">Pilih Produk <span class="required">*</span></label>
                <select
                    id="product_id"
                    name="product_id"
                    class="{{ $errors->has('product_id') ? 'is-invalid' : '' }}"
                    required
                >
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($products as $product)
                        <option
                            value="{{ $product->id }}"
                            {{ (string) old('product_id', $selectedProductId) === (string) $product->id ? 'selected' : '' }}
                        >
                            {{ $product->name }} ({{ $product->category?->name ?? 'Tanpa Kategori' }}) — Stok: {{ $product->stock }} unit
                        </option>
                    @endforeach
                </select>
                @error('product_id')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="type">Jenis Transaksi <span class="required">*</span></label>
                    <select
                        id="type"
                        name="type"
                        class="{{ $errors->has('type') ? 'is-invalid' : '' }}"
                        required
                    >
                        <option value="in" {{ old('type', 'in') === 'in' ? 'selected' : '' }}>▲ Barang Masuk - Menambah Stok</option>
                        <option value="out" {{ old('type') === 'out' ? 'selected' : '' }}>▼ Barang Keluar - Mengurangi Stok</option>
                    </select>
                    @error('type')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="amount">Jumlah (unit) <span class="required">*</span></label>
                    <input
                        type="number"
                        id="amount"
                        name="amount"
                        min="1"
                        value="{{ old('amount', 1) }}"
                        placeholder="Masukkan jumlah barang"
                        class="{{ $errors->has('amount') ? 'is-invalid' : '' }}"
                        required
                    >
                    @error('amount')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="notes">Catatan (Opsional)</label>
                <textarea
                    id="notes"
                    name="notes"
                    placeholder="Contoh: Penambahan stok dari pemasok utama / Pengeluaran untuk operasional..."
                >{{ old('notes') }}</textarea>
                @error('notes')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                <a href="{{ route('transaction.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
