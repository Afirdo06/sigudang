<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Gudang DKJ</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('app.css') }}?v={{ filemtime(public_path('app.css')) }}">
</head>
<body>
@auth
@php
    $me = auth()->user();
    $icons = [
        'box' => '<path d="M21 8v13H3V8"/><path d="M1 3h22v5H1z"/><path d="M10 12h4"/>',
        'swap' => '<polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/>',
        'in' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>',
        'out' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>',
        'log' => '<line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/>',
        'layers' => '<polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>',
        'users' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'menu' => '<line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>',
    ];
    $items = [
        ['Stok', route('dashboard'), request()->routeIs('dashboard'), 'box'],
        ['Transaksi', route('transactions.index'), request()->routeIs('transactions.index'), 'swap'],
    ];
    if ($me->role === 'staf') {
        $items[] = ['Bahan Masuk', route('transactions.create', 'masuk'), request()->is('transaksi/masuk/baru'), 'in'];
        $items[] = ['Bahan Keluar', route('transactions.create', 'keluar'), request()->is('transaksi/keluar/baru'), 'out'];
    }
    if ($me->hasRole('manajer', 'admin')) {
        $items[] = ['Log Aktivitas', route('logs'), request()->routeIs('logs'), 'log'];
    }
    if ($me->role === 'admin') {
        $items[] = ['Bahan', route('materials.index'), request()->routeIs('materials.*'), 'layers'];
        $items[] = ['Pengguna', route('users.index'), request()->routeIs('users.*'), 'users'];
    }
@endphp
<div class="app-shell d-lg-flex">
    <div class="sidebar-col">
        <aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar" aria-label="Menu utama">
            <div class="offcanvas-header d-lg-none justify-content-end pb-0">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup menu"></button>
            </div>
            <div class="sidebar-brand">
                <span class="brand-tile"><img src="{{ asset('logo-dkj.jpg') }}" alt="PT Dunia Kimia Jaya"></span>
                <span class="brand-name">Sistem Gudang<span class="brand-sub">PT Dunia Kimia Jaya</span></span>
            </div>
            <div class="offcanvas-body">
                <nav class="side-nav">
                    @foreach ($items as [$label, $url, $active, $icon])
                        <a href="{{ $url }}" @class(['side-link', 'active' => $active])>
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icons[$icon] !!}</svg>
                            <span>{{ $label }}</span>
                        </a>
                    @endforeach
                </nav>
                <div class="side-user">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="avatar">{{ mb_strtoupper(mb_substr($me->name, 0, 1)) }}</span>
                        <span class="who">
                            <strong>{{ $me->name }}</strong>
                            <small>{{ config('gudang.roles')[$me->role] }}</small>
                        </span>
                    </div>
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-light btn-logout btn-sm w-100">Keluar</button>
                    </form>
                </div>
            </div>
        </aside>
    </div>

    <div class="flex-grow-1" style="min-width: 0;">
        <header class="topbar d-lg-none">
            <button class="btn topbar-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Buka menu">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">{!! $icons['menu'] !!}</svg>
            </button>
            <img src="{{ asset('logo-dkj.jpg') }}" alt="PT Dunia Kimia Jaya">
            <span class="t-name">Sistem Gudang</span>
        </header>
        <main class="content-main">
            @include('notices')
            @yield('content')
        </main>
    </div>
</div>
<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
@else
    @yield('content')
@endauth
</body>
</html>
