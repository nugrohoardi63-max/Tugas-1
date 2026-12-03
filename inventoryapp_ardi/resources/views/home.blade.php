@extends('layouts.app')

@section('title', 'Beranda - Aplikasi Inventaris')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @guest
        <div class="card" style="text-align: center; padding: 52px 32px; max-width: 640px; margin: 24px auto;">
            <div style="font-size: 4rem; margin-bottom: 16px;">📦</div>
            <h1 class="card-title" style="justify-content: center; font-size: 2.1rem; margin-bottom: 10px;">
                Aplikasi Inventaris
            </h1>
            <p class="card-subtitle" style="font-size: 1rem; max-width: 480px; margin: 0 auto 28px; line-height: 1.7;">
                Aplikasi manajemen inventaris lengkap dengan pengelolaan Kategori, Produk beserta unggah gambar, Profil Pengguna, serta pencatatan Transaksi barang masuk dan keluar berbasis peran Admin dan Staf.
            </p>
            <div class="form-actions" style="justify-content: center;">
                <a href="{{ route('login') }}" class="btn btn-primary">🔐 Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-secondary">📝 Daftar Akun Baru</a>
            </div>
        </div>
    @else
        <div class="card" style="margin-bottom: 24px;">
            <div class="card-header" style="margin-bottom: 0; padding-bottom: 0; border-bottom: none;">
                <div>
                    <h1 class="card-title">
                        Halo, {{ auth()->user()->name }}!
                        <span class="badge {{ auth()->user()->isAdmin() ? 'badge-admin' : 'badge-staff' }}">
                            {{ auth()->user()->isAdmin() ? 'ADMIN' : 'STAF' }}
                        </span>
                    </h1>
                    <p class="card-subtitle">
                        @if (auth()->user()->isAdmin())
                            Anda masuk sebagai <strong>Admin</strong> — Anda memiliki akses penuh untuk mengelola Kategori, Produk, Transaksi, dan Profil.
                        @else
                            Anda masuk sebagai <strong>Staf</strong> — Anda dapat melihat daftar dan rincian Produk, mencatat Transaksi masuk/keluar, serta mengelola Profil Anda.
                        @endif
                    </p>
                </div>
                <div class="actions">
                    <a href="{{ route('transaction.create') }}" class="btn btn-success btn-sm">+ Transaksi</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('product.create') }}" class="btn btn-primary btn-sm">+ Produk</a>
                        <a href="{{ route('category.create') }}" class="btn btn-info btn-sm">+ Kategori</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="stat-grid" style="margin-bottom: 24px;">
            <div class="stat-card">
                <div class="stat-label">Total Kategori</div>
                <div class="stat-value">{{ $stats['categories'] }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Produk</div>
                <div class="stat-value">{{ $stats['products'] }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Stok Barang</div>
                <div class="stat-value">{{ $stats['total_stock'] }} unit</div>
            </div>
            <div class="stat-card stat-in">
                <div class="stat-label">Barang Masuk</div>
                <div class="stat-value">+{{ $stats['stock_in'] }}</div>
            </div>
            <div class="stat-card stat-out">
                <div class="stat-label">Barang Keluar</div>
                <div class="stat-value">-{{ $stats['stock_out'] }}</div>
            </div>
        </div>

        <div class="card" style="margin-bottom: 24px;">
            <div class="card-header">
                <div>
                    <h2 class="card-title" style="font-size: 1.3rem;">⇅ Transaksi Terbaru</h2>
                    <p class="card-subtitle">5 aktivitas transaksi keluar/masuk barang terakhir.</p>
                </div>
                <a href="{{ route('transaction.index') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
            </div>

            @if ($recentTransactions->isEmpty())
                <div class="empty-state" style="padding: 24px 16px;">
                    <p style="margin-bottom: 12px;">Belum ada transaksi tercatat.</p>
                    <a href="{{ route('transaction.create') }}" class="btn btn-primary btn-sm">+ Buat Transaksi</a>
                </div>
            @else
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Jenis</th>
                                <th>Jumlah</th>
                                <th>Petugas</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentTransactions as $trx)
                                <tr>
                                    <td>
                                        @if ($trx->product)
                                            <a href="{{ route('product.show', $trx->product->id) }}" style="color: #4c51bf; font-weight: 700; text-decoration: none;">
                                                {{ $trx->product->name }}
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td><span class="badge">{{ $trx->product?->category?->name ?? '-' }}</span></td>
                                    <td>
                                        @if ($trx->type === 'in')
                                            <span class="badge badge-success">▲ Masuk</span>
                                        @else
                                            <span class="badge badge-danger">▼ Keluar</span>
                                        @endif
                                    </td>
                                    <td><strong>{{ $trx->amount }} unit</strong></td>
                                    <td>{{ $trx->user?->name ?? '-' }}</td>
                                    <td>{{ $trx->created_at?->format('d M Y H:i') ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        @if ($lowStockProducts->isNotEmpty())
            <div class="card">
                <div class="card-header">
                    <div>
                        <h2 class="card-title" style="font-size: 1.3rem;">⚠️ Produk Stok Menipis (&le; 5 unit)</h2>
                        <p class="card-subtitle">Segera lakukan penambahan stok untuk produk berikut.</p>
                    </div>
                    <a href="{{ route('product.index') }}" class="btn btn-secondary btn-sm">Semua Produk</a>
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($lowStockProducts as $item)
                                <tr>
                                    <td><strong>{{ $item->name }}</strong></td>
                                    <td><span class="badge">{{ $item->category?->name ?? '-' }}</span></td>
                                    <td>
                                        <span class="badge {{ $item->stock > 0 ? 'badge-warning' : 'badge-danger' }}">
                                            {{ $item->stock }} unit
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('transaction.create', ['product_id' => $item->id]) }}" class="btn btn-success btn-sm">Tambah Stok</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @endguest
@endsection
