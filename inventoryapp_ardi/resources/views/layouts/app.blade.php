<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aplikasi Inventaris')</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #2d3748;
            padding-bottom: 48px;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 14px 24px;
            margin-bottom: 32px;
        }

        .navbar-inner {
            max-width: 1120px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .brand {
            font-size: 1.2rem;
            font-weight: 700;
            color: #4c51bf;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .nav-link {
            text-decoration: none;
            color: #4a5568;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 8px 14px;
            border-radius: 999px;
            transition: background 0.2s, color 0.2s;
            border: none;
            background: transparent;
            cursor: pointer;
            font-family: inherit;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #edf2f7;
            color: #5a67d8;
        }

        .nav-user {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding-left: 10px;
            margin-left: 6px;
            border-left: 1px solid #e2e8f0;
        }

        .nav-logout {
            background: #fff5f5;
            color: #c53030;
        }

        .nav-logout:hover {
            background: #fed7d7;
            color: #9b2c2c;
        }

        .page-wrapper {
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .auth-card-wrapper {
            max-width: 480px;
            margin: 24px auto;
        }

        .auth-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #edf2f7;
            font-size: 0.9rem;
            color: #718096;
        }

        .auth-footer a {
            color: #5a67d8;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        .card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.16);
            padding: 32px 36px;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
            padding-bottom: 18px;
            border-bottom: 1px solid #edf2f7;
        }

        .card-title {
            font-size: 1.55rem;
            color: #1a202c;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .card-subtitle {
            color: #718096;
            font-size: 0.92rem;
            margin-top: 4px;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(185px, 1fr));
            gap: 16px;
        }

        .stat-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 20px 22px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
            border-top: 4px solid #667eea;
        }

        .stat-card.stat-in {
            border-top-color: #38a169;
        }

        .stat-card.stat-out {
            border-top-color: #e53e3e;
        }

        .stat-label {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #718096;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 1.7rem;
            font-weight: 800;
            color: #1a202c;
        }

        .badge {
            display: inline-block;
            background: #ebf4ff;
            color: #4c51bf;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 4px 11px;
            border-radius: 999px;
        }

        .badge-success {
            background: #c6f6d5;
            color: #22543d;
        }

        .badge-warning {
            background: #fefcbf;
            color: #975a16;
        }

        .badge-danger {
            background: #fed7d7;
            color: #9b2c2c;
        }

        .badge-admin {
            background: #e9d8fd;
            color: #553c9a;
        }

        .badge-staff {
            background: #bee3f8;
            color: #2a4365;
        }

        .alert {
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 22px;
            font-size: 0.92rem;
        }

        .alert-success {
            background: #f0fff4;
            border: 1px solid #9ae6b4;
            color: #22543d;
        }

        .alert-error {
            background: #fff5f5;
            border: 1px solid #feb2b2;
            color: #9b2c2c;
        }

        .alert-error ul {
            margin-left: 18px;
            margin-top: 4px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.15s, opacity 0.15s;
            font-family: inherit;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.82rem;
            border-radius: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(102, 126, 234, 0.35);
        }

        .btn-primary:hover {
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
        }

        .btn-success {
            background: #c6f6d5;
            color: #22543d;
        }

        .btn-success:hover {
            background: #9ae6b4;
        }

        .btn-secondary {
            background: #edf2f7;
            color: #4a5568;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
        }

        .btn-info {
            background: #ebf8ff;
            color: #2b6cb0;
        }

        .btn-info:hover {
            background: #bee3f8;
        }

        .btn-warning {
            background: #fefcbf;
            color: #975a16;
        }

        .btn-warning:hover {
            background: #faf089;
        }

        .btn-danger {
            background: #fed7d7;
            color: #c53030;
        }

        .btn-danger:hover {
            background: #feb2b2;
        }

        .filter-bar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
            margin-bottom: 20px;
        }

        .filter-bar input[type="text"],
        .filter-bar select {
            width: auto;
            min-width: 200px;
            padding: 9px 12px;
            font-size: 0.88rem;
        }

        .filter-tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background: #f7fafc;
            color: #4a5568;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            text-align: left;
            padding: 13px 14px;
            border-bottom: 2px solid #e2e8f0;
        }

        tbody td {
            padding: 14px;
            border-bottom: 1px solid #edf2f7;
            vertical-align: middle;
            font-size: 0.92rem;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .product-thumb {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            display: block;
        }

        .product-thumb-placeholder {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            background: #edf2f7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .product-detail-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 24px;
            align-items: start;
        }

        .product-detail-image {
            width: 100%;
            max-height: 300px;
            object-fit: cover;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }

        .product-detail-image-placeholder {
            width: 100%;
            height: 240px;
            border-radius: 14px;
            background: #edf2f7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
        }

        .actions {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .actions form {
            display: inline;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
        }

        label .required {
            color: #e53e3e;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            padding: 11px 14px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.95rem;
            color: #2d3748;
            font-family: inherit;
            outline: none;
            background: #ffffff;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="number"]:focus,
        input[type="file"]:focus,
        select:focus,
        textarea:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
        }

        input.is-invalid,
        select.is-invalid,
        textarea.is-invalid {
            border-color: #fc8181;
        }

        textarea {
            min-height: 115px;
            resize: vertical;
        }

        .field-error {
            color: #e53e3e;
            font-size: 0.82rem;
            margin-top: 6px;
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 24px;
            flex-wrap: wrap;
        }

        .detail-grid {
            display: grid;
            gap: 14px;
        }

        .detail-item {
            background: #f7fafc;
            border: 1px solid #edf2f7;
            border-radius: 12px;
            padding: 15px 18px;
        }

        .detail-label {
            font-size: 0.76rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #718096;
            margin-bottom: 6px;
        }

        .detail-value {
            font-size: 0.98rem;
            color: #1a202c;
            line-height: 1.6;
            word-break: break-word;
        }

        .empty-state {
            text-align: center;
            padding: 48px 20px;
            color: #718096;
        }

        .empty-state .icon {
            font-size: 3rem;
            margin-bottom: 12px;
        }

        .empty-state p {
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .form-grid-2,
            .product-detail-layout {
                grid-template-columns: 1fr;
            }
            .card {
                padding: 22px 18px;
            }
            .nav-user {
                border-left: none;
                padding-left: 0;
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-inner">
            <a href="{{ route('home') }}" class="brand">📦 Aplikasi Inventaris</a>
            <div class="nav-links">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>

                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('category.index') }}" class="nav-link {{ request()->routeIs('category.*') ? 'active' : '' }}">Kategori</a>
                    @endif

                    <a href="{{ route('product.index') }}" class="nav-link {{ request()->routeIs('product.*') ? 'active' : '' }}">Produk</a>
                    <a href="{{ route('transaction.index') }}" class="nav-link {{ request()->routeIs('transaction.*') ? 'active' : '' }}">Transaksi</a>
                    <a href="{{ route('profile.index') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">Profil</a>

                    <div class="nav-user">
                        <span class="badge {{ auth()->user()->isAdmin() ? 'badge-admin' : 'badge-staff' }}">
                            {{ auth()->user()->name }} ({{ auth()->user()->isAdmin() ? 'ADMIN' : 'STAF' }})
                        </span>
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="nav-link nav-logout">Keluar</button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}">Masuk</a>
                    <a href="{{ route('register') }}" class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="page-wrapper">
        @yield('content')
    </main>
</body>
</html>
