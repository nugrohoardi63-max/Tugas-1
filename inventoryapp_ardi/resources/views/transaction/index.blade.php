@extends('layouts.app')

@section('title', 'Daftar Transaksi - Aplikasi Inventaris')

@section('content')
    <div class="stat-grid" style="margin-bottom: 24px;">
        <div class="stat-card">
            <div class="stat-label">Total Transaksi</div>
            <div class="stat-value">{{ $totalTransactions }}</div>
        </div>
        <div class="stat-card stat-in">
            <div class="stat-label">Total Barang Masuk</div>
            <div class="stat-value">+{{ $totalIn }} unit</div>
        </div>
        <div class="stat-card stat-out">
            <div class="stat-label">Total Barang Keluar</div>
            <div class="stat-value">-{{ $totalOut }} unit</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h1 class="card-title">
                    ⇅ Daftar Transaksi
                    <span class="badge">{{ $transactions->count() }} data</span>
                </h1>
                <p class="card-subtitle">Riwayat keluar dan masuk barang inventaris beserta petugas yang mencatat.</p>
            </div>
            <a href="{{ route('transaction.create') }}" class="btn btn-primary">+ Buat Transaksi</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="filter-tabs" style="margin-bottom: 20px;">
            <a href="{{ route('transaction.index') }}" class="btn btn-sm {{ ! $type ? 'btn-primary' : 'btn-secondary' }}">
                Semua
            </a>
            <a href="{{ route('transaction.index', ['type' => 'in']) }}" class="btn btn-sm {{ $type === 'in' ? 'btn-success' : 'btn-secondary' }}">
                ▲ Barang Masuk
            </a>
            <a href="{{ route('transaction.index', ['type' => 'out']) }}" class="btn btn-sm {{ $type === 'out' ? 'btn-danger' : 'btn-secondary' }}">
                ▼ Barang Keluar
            </a>
        </div>

        @if ($transactions->isEmpty())
            <div class="empty-state">
                <div class="icon">🧾</div>
                <p>Belum ada data transaksi tercatat.</p>
                <a href="{{ route('transaction.create') }}" class="btn btn-primary">+ Buat Transaksi Pertama</a>
            </div>
        @else
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 55px;">No</th>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Petugas</th>
                            <th>Catatan</th>
                            <th style="width: 155px;">Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $index => $trx)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if ($trx->product)
                                        <a href="{{ route('product.show', $trx->product->id) }}" style="color: #4c51bf; font-weight: 700; text-decoration: none;">
                                            {{ $trx->product->name }}
                                        </a>
                                    @else
                                        <span>-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge">{{ $trx->product?->category?->name ?? '-' }}</span>
                                </td>
                                <td>
                                    @if ($trx->type === 'in')
                                        <span class="badge badge-success">▲ Masuk</span>
                                    @else
                                        <span class="badge badge-danger">▼ Keluar</span>
                                    @endif
                                </td>
                                <td><strong>{{ $trx->amount }} unit</strong></td>
                                <td>
                                    {{ $trx->user?->name ?? '-' }}
                                    @if ($trx->user)
                                        <div style="font-size: 0.75rem; color: #718096;">{{ $trx->user->isAdmin() ? 'Admin' : 'Staf' }}</div>
                                    @endif
                                </td>
                                <td>{{ $trx->notes ?: '-' }}</td>
                                <td>{{ $trx->created_at?->format('d M Y H:i') ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
