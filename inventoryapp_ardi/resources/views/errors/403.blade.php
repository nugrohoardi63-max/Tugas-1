@extends('layouts.app')

@section('title', '403 - Akses Ditolak')

@section('content')
    <div class="auth-card-wrapper">
        <div class="card" style="text-align: center;">
            <div style="font-size: 3.5rem; margin-bottom: 12px;">🚫</div>
            <h1 class="card-title" style="justify-content: center; margin-bottom: 8px;">403 - Akses Ditolak</h1>
            <p class="card-subtitle" style="margin-bottom: 24px;">
                {{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk mengakses halaman ini.' }}
            </p>
            <div class="form-actions" style="justify-content: center;">
                <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Beranda</a>
                <a href="{{ route('product.index') }}" class="btn btn-secondary">Lihat Daftar Produk</a>
            </div>
        </div>
    </div>
@endsection
