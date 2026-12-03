@extends('layouts.app')

@section('title', 'Daftar Produk - Aplikasi Inventaris')

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <h1 class="card-title">
                    📦 Daftar Produk
                    <span class="badge">{{ $products->count() }} produk</span>
                </h1>
                <p class="card-subtitle">Daftar seluruh produk beserta kategori, harga, stok, dan akses transaksi.</p>
            </div>
            <div class="actions">
                <a href="{{ route('transaction.create') }}" class="btn btn-success">⇅ Catat Transaksi</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('product.create') }}" class="btn btn-primary">+ Tambah Produk</a>
                @endif
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <form action="{{ route('product.index') }}" method="GET" class="filter-bar">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama atau deskripsi produk..."
            >
            <select name="category_id">
                <option value="">-- Semua Kategori --</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-secondary btn-sm">Saring</button>
            @if (request()->filled('search') || request()->filled('category_id'))
                <a href="{{ route('product.index') }}" class="btn btn-secondary btn-sm">Atur Ulang</a>
            @endif
        </form>

        @if ($products->isEmpty())
            <div class="empty-state">
                <div class="icon">📦</div>
                <p>Belum ada data produk yang sesuai.</p>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('product.create') }}" class="btn btn-primary">+ Tambah Produk Pertama</a>
                @endif
            </div>
        @else
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 55px;">No</th>
                            <th style="width: 85px;">Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th style="width: 95px;">Stok</th>
                            <th style="width: 280px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $index => $product)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if ($product->image)
                                        <img
                                            src="{{ asset('storage/'.$product->image) }}"
                                            alt="{{ $product->name }}"
                                            class="product-thumb"
                                        >
                                    @else
                                        <div class="product-thumb-placeholder">📦</div>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $product->name }}</strong>
                                    <div style="font-size: 0.82rem; color: #718096; margin-top: 2px;">
                                        {{ \Illuminate\Support\Str::limit($product->description, 60) }}
                                    </div>
                                </td>
                                <td>
                                    @if ($product->category)
                                        @if (auth()->user()->isAdmin())
                                            <a href="{{ route('category.show', $product->category->id) }}" class="badge" style="text-decoration: none;">
                                                {{ $product->category->name }}
                                            </a>
                                        @else
                                            <span class="badge">{{ $product->category->name }}</span>
                                        @endif
                                    @else
                                        <span class="badge">-</span>
                                    @endif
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
                                        <a href="{{ route('transaction.create', ['product_id' => $product->id]) }}" class="btn btn-success btn-sm">Transaksi</a>
                                        @if (auth()->user()->isAdmin())
                                            <a href="{{ route('product.edit', $product->id) }}" class="btn btn-warning btn-sm">Ubah</a>
                                            <form action="{{ route('product.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk \'{{ addslashes($product->name) }}\'?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        @endif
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
