<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Admin Dessert</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@500;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
<aside class="sidebar" id="sidebar">
    <div class="p-4 serif fs-5 border-bottom border-secondary">Dessert House</div>
    <nav class="mt-3">
        <a href="{{ route('admin.dessert.index') }}" class="{{ request()->routeIs('admin.dessert.*') ? 'active' : '' }}">Data Menu Dessert</a>
        <a href="{{ route('home') }}" target="_blank">Lihat halaman depan</a>
    </nav>
</aside>

<div class="admin-main">
    <div class="admin-top d-flex justify-content-between align-items-center px-3 px-lg-4 py-3">
        <button class="btn btn-line d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('open')" aria-label="Menu">&#9776;</button>
        <strong class="d-none d-lg-block">@yield('title')</strong>
        <form method="POST" action="{{ route('logout') }}" class="d-flex align-items-center gap-3">
            @csrf
            <span class="small">{{ auth()->user()->name }}</span>
            <button class="btn btn-line btn-sm">Keluar</button>
        </form>
    </div>

    <div class="p-3 p-lg-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-0" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @yield('content')
    </div>
    <footer class="px-4 pb-4 small text-muted">&copy; {{ date('Y') }} Prodi Sistem Informasi &ndash; Universitas Pamulang</footer>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@stack('scripts')
</body>
</html>
