<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Admin') - ATASI</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    @vite(['resources/js/app.js', 'resources/css/app.css'])
     
    <script src="https://cdn.tiny.cloud/1/47fzwrgx346595cb5r9ny3jrcshe9tc0olidkl7ahe4wcji3/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>

    <style>
        body {
            background-color: #f8f9fa;
        }

        /* Sidebar kiri */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #212529;
            color: #fff;
            display: flex;
            flex-direction: column;
        }

        .sidebar .brand {
            font-size: 1.3rem;
            font-weight: bold;
            padding: 20px 15px;
            background-color: #1a1d20;
            border-bottom: 1px solid #343a40;
        }

        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            border-left: 4px solid transparent;
            transition: all 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #343a40;
            color: #fff;
            border-left: 4px solid #0d6efd;
        }

        .sidebar .logout {
            margin-top: auto;
            padding: 15px 20px;
            border-top: 1px solid #343a40;
        }

        /* Konten kanan */
        .content {
            margin-left: 250px;
            padding: 20px;
        }

        .content-header {
            background: #fff;
            padding: 15px 20px;
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .nav-user {
            color: #6c757d;
        }
    </style>
</head>

<body>

    {{-- Sidebar --}}
    <div class="sidebar">
        <div class="brand d-flex align-items-center">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" width="35" height="35" class="me-2 rounded">
            <span>ATASI Admin</span>
        </div>

        <nav class="flex-grow-1 mt-3">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->is('admin') ? 'active' : '' }}">🏠 Dashboard</a>
            <a href="{{ route('admin.anggota') }}" class="{{ request()->is('admin/anggota*') ? 'active' : '' }}">👥 Data Anggota</a>
            <a href="{{ route('menu.index') }}" class="{{ request()->is('admin/menu*') ? 'active' : '' }}">📋 Data Menu</a>
            <a href="{{ route('post.index') }}" class="{{ request()->is('admin/post*') ? 'active' : '' }}">📄 Data Halaman</a>
            <a href="{{ route('admin.galeri') }}" class="{{ request()->is('admin/galeri*') ? 'active' : '' }}">🖼️ Data Galeri</a>
            <a href="{{ route('admin.pengumuman') }}" class="{{ request()->is('admin/pengumuman*') ? 'active' : '' }}">📢 Data Pengumuman</a>
            <a href="{{ route('admin.password') }}" class="{{ request()->is('admin/password*') ? 'active' : '' }}">🔒 Edit Password</a>
        </nav>

        <div class="logout">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger w-100">Logout</button>
            </form>
        </div>
    </div>

    {{-- Konten --}}
    <div class="content">
        <div class="content-header d-flex justify-content-between align-items-center">
            <h4 class="fw-bold">@yield('title', 'Dashboard')</h4>
            <span class="nav-user">👤 {{ Auth::user()->name ?? 'Admin' }}</span>
        </div>

        {{-- Konten Dinamis --}}
        @yield('content')
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
