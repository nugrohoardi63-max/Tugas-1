@extends('layouts.app')

@section('title', 'Rincian Produk - Aplikasi Inventaris')

@section('content')
    <div class="card" style="margin-bottom: 24px;">
        <div class="card-header">
            <div>
                <h1 class="card-title">{{ $product->name }}</h1>
                <p class="card-subtitle">Rincian informasi produk, stok terkini, dan transaksi cepat.</p>
            </div>
            <a href="{{ route('product.index') }}" class="btn btn-secondary">&larr; Kembali ke Produk</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Terjadi kesalahan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="product-detail-layout">
            <div>
                @if ($product->image)
                    <img
                        src="{{ asset('storage/'.$product->image) }}"
                        alt="{{ $product->name }}"
                        class="product-detail-image"
                    >
                @else
                    <div class="product-detail-image-placeholder">📦</div>
                @endif
            </div>

            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">Kategori</div>
                    <div class="detail-value">
                        @if ($product->category)
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('category.show', $product->category->id) }}" class="badge" style="text-decoration: none;">
                                    {{ $product->category->name }}
                                </a>
                            @else
                                <span class="badge">{{ $product->category->name }}</span>
                            @endif
                        @else
                            -
                        @endif
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Harga</div>
                    <div class="detail-value">
                        <strong style="font-size: 1.25rem; color: #4c51bf;">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </strong>
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Stok Tersedia</div>
                    <div class="detail-value">
                        <span class="badge {{ $product->stock > 5 ? 'badge-success' : ($product->stock > 0 ? 'badge-warning' : 'badge-danger') }}" style="font-size: 0.95rem;">
                            {{ $product->stock }} unit
                        </span>
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Deskripsi</div>
                    <div class="detail-value">{!! nl2br(e($product->description)) !!}</div>
                </div>
            </div>
        </div>

        @if (auth()->user()->isAdmin())
            <div class="form-actions">
                <a href="{{ route('product.edit', $product->id) }}" class="btn btn-warning">Ubah Produk</a>
                <form action="{{ route('product.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk \'{{ addslashes($product->name) }}\'?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus Produk</button>
                </form>
            </div>
        @endif
    </div>

    <div class="card" style="margin-bottom: 24px;">
        <div class="card-header">
            <div>
                <h2 class="card-title" style="font-size: 1.3rem;">⇅ Catat Transaksi Produk Ini</h2>
                <p class="card-subtitle">Tambahkan transaksi barang masuk atau barang keluar langsung untuk produk ini.</p>
            </div>
            <a href="{{ route('transaction.index') }}" class="btn btn-secondary btn-sm">Lihat Semua Transaksi</a>
        </div>

        <form action="{{ route('transaction.store') }}" method="POST">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="redirect_to" value="product">

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="type">Jenis Transaksi <span class="required">*</span></label>
                    <select id="type" name="type" class="{{ $errors->has('type') ? 'is-invalid' : '' }}" required>
                        <option value="in" {{ old('type') === 'in' ? 'selected' : '' }}>Barang Masuk - Tambah Stok</option>
                        <option value="out" {{ old('type') === 'out' ? 'selected' : '' }}>Barang Keluar - Kurangi Stok</option>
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
                    style="min-height: 75px;"
                    placeholder="Contoh: Penambahan stok dari pemasok / Pengiriman ke cabang..."
                >{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
        </form>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title" style="font-size: 1.3rem;">
                    📋 Riwayat Transaksi Produk
                    <span class="badge">{{ $product->transactions->count() }} transaksi</span>
                </h2>
            </div>
        </div>

        @if ($product->transactions->isEmpty())
            <div class="empty-state" style="padding: 28px 20px;">
                <p style="margin-bottom: 0;">Belum ada riwayat transaksi untuk produk ini.</p>
            </div>
        @else
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Petugas</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($product->transactions as $trx)
                            <tr>
                                <td>{{ $trx->created_at?->format('d M Y H:i') ?? '-' }}</td>
                                <td>
                                    @if ($trx->type === 'in')
                                        <span class="badge badge-success">▲ Masuk</span>
                                    @else
                                        <span class="badge badge-danger">▼ Keluar</span>
                                    @endif
                                </td>
                                <td><strong>{{ $trx->amount }} unit</strong></td>
                                <td>{{ $trx->user?->name ?? '-' }}</td>
                                <td>{{ $trx->notes ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
