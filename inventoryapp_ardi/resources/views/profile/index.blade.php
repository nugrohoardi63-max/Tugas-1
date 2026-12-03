@extends('layouts.app')

@section('title', 'Profil Saya - Aplikasi Inventaris')

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <h1 class="card-title">
                    👤 Profil Saya
                    <span class="badge">{{ $user->isAdmin() ? 'ADMIN' : 'STAF' }}</span>
                </h1>
                <p class="card-subtitle">
                    {{ $profile ? 'Perbarui informasi profil Anda di bawah ini.' : 'Anda belum memiliki profil. Silakan lengkapi data profil Anda.' }}
                </p>
            </div>
            <a href="{{ route('home') }}" class="btn btn-secondary">&larr; Beranda</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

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

        <div class="detail-grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); margin-bottom: 28px;">
            <div class="detail-item">
                <div class="detail-label">Nama Akun</div>
                <div class="detail-value"><strong>{{ $user->name }}</strong></div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Surel</div>
                <div class="detail-value">{{ $user->email }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Peran</div>
                <div class="detail-value">
                    <span class="badge {{ $user->isAdmin() ? 'badge-admin' : 'badge-staff' }}">
                        {{ $user->isAdmin() ? 'Admin' : 'Staf' }}
                    </span>
                </div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Status Profil</div>
                <div class="detail-value">
                    @if ($profile)
                        <span class="badge badge-success">Sudah Dilengkapi</span>
                    @else
                        <span class="badge badge-warning">Belum Dibuat</span>
                    @endif
                </div>
            </div>
        </div>

        <form action="{{ $profile ? route('profile.update') : route('profile.store') }}" method="POST">
            @csrf
            @if ($profile)
                @method('PUT')
            @endif

            <div class="form-group">
                <label for="age">Umur <span class="required">*</span></label>
                <input
                    type="number"
                    id="age"
                    name="age"
                    min="1"
                    max="150"
                    value="{{ old('age', $profile->age ?? '') }}"
                    placeholder="Contoh: 25"
                    class="{{ $errors->has('age') ? 'is-invalid' : '' }}"
                    required
                >
                @error('age')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="bio">Biodata <span class="required">*</span></label>
                <textarea
                    id="bio"
                    name="bio"
                    placeholder="Ceritakan singkat tentang diri dan tugas Anda..."
                    class="{{ $errors->has('bio') ? 'is-invalid' : '' }}"
                    required
                >{{ old('bio', $profile->bio ?? '') }}</textarea>
                @error('bio')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    {{ $profile ? 'Perbarui Profil' : 'Buat Profil' }}
                </button>
                <a href="{{ route('home') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
