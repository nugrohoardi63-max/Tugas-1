@extends('layouts.app')

@section('title', 'Rincian Kategori - Aplikasi Inventaris')

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <h1 class="card-title">Rincian Kategori</h1>
                <p class="card-subtitle">Informasi lengkap mengenai kategori yang dipilih.</p>
            </div>
            <a href="{{ route('category.index') }}" class="btn btn-secondary">&larr; Kembali ke Daftar</a>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <div class="detail-label">ID Kategori</div>
                <div class="detail-value">#{{ $category->id }}</div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Nama Kategori</div>
                <div class="detail-value"><strong>{{ $category->name }}</strong></div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Deskripsi</div>
                <div class="detail-value">{!! nl2br(e($category->description)) !!}</div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Dibuat Pada</div>
                <div class="detail-value">{{ $category->created_at?->format('d M Y, H:i:s') ?? '-' }}</div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Terakhir Diperbarui</div>
                <div class="detail-value">{{ $category->updated_at?->format('d M Y, H:i:s') ?? '-' }}</div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('category.edit', $category->id) }}" class="btn btn-warning">Ubah Kategori</a>
            <form action="{{ route('category.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori \'{{ addslashes($category->name) }}\'?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus Kategori</button>
            </form>
            <a href="{{ route('category.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    <div class="card" style="margin-top: 24px;">
        <div class="card-header">
            <div>
                <h2 class="card-title" style="font-size: 1.35rem;">
                    📦 Daftar Produk dalam Kategori {{ $category->name }}
                    <span class="badge">{{ $category->products->count() }} produk</span>
                </h2>
                <p class="card-subtitle">Produk yang terhubung dengan kategori ini melalui relasi data.</p>
            </div>
            <a href="{{ route('product.create', ['category_id' => $category->id]) }}" class="btn btn-primary btn-sm">+ Tambah Produk di Kategori Ini</a>
        </div>

        @if ($category->products->isEmpty())
            <div class="empty-state" style="padding: 32px 20px;">
                <div class="icon">📦</div>
                <p>Belum ada produk pada kategori ini.</p>
                <a href="{{ route('product.create', ['category_id' => $category->id]) }}" class="btn btn-primary btn-sm">+ Tambah Produk</a>
            </div>
        @else
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 55px;">No</th>
                            <th style="width: 80px;">Gambar</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th style="width: 100px;">Stok</th>
                            <th style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($category->products as $index => $product)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if ($product->image)
                                        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="product-thumb">
                                    @else
                                        <div class="product-thumb-placeholder">📦</div>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $product->name }}</strong>
                                    <div style="font-size: 0.82rem; color: #718096;">
                                        {{ \Illuminate\Support\Str::limit($product->description, 70) }}
                                    </div>
                                </td>
                                <td><strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong></td>
                                <td>
                                    <span class="badge {{ $product->stock > 5 ? 'badge-success' : ($product->stock > 0 ? 'badge-warning' : 'badge-danger') }}">
                                        {{ $product->stock }} unit
                                    </span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('product.show', $product->id) }}" class="btn btn-info btn-sm">Rincian</a>
                                        <a href="{{ route('product.edit', $product->id) }}" class="btn btn-warning btn-sm">Ubah</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
