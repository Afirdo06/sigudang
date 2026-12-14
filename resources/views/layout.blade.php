<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Gudang DKJ</title>
    <link rel="stylesheet" href="{{ asset('app.css') }}?v={{ filemtime(public_path('app.css')) }}">
</head>
<body>
@auth
    <header>
        <div class="brand">
            <img src="{{ asset('logo-dkj.jpg') }}" alt="PT Dunia Kimia Jaya">
            <span>Sistem Gudang</span>
        </div>
        <div class="who">
            <div>{{ auth()->user()->name }}<small>{{ config('gudang.roles')[auth()->user()->role] }}</small></div>
            <form method="post" action="{{ route('logout') }}">@csrf <button class="plain">Keluar</button></form>
        </div>
    </header>
    <nav>
        <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>Stok</a>
        <a href="{{ route('transactions.index') }}" @class(['active' => request()->routeIs('transactions.index')])>Transaksi</a>
        @if (auth()->user()->role === 'staf')
            <a href="{{ route('transactions.create', 'masuk') }}" @class(['active' => request()->is('transaksi/masuk/baru')])>Bahan Masuk</a>
            <a href="{{ route('transactions.create', 'keluar') }}" @class(['active' => request()->is('transaksi/keluar/baru')])>Bahan Keluar</a>
        @endif
        @if (auth()->user()->hasRole('manajer', 'admin'))
            <a href="{{ route('logs') }}" @class(['active' => request()->routeIs('logs')])>Log Aktivitas</a>
        @endif
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('materials.index') }}" @class(['active' => request()->routeIs('materials.*')])>Bahan</a>
            <a href="{{ route('users.index') }}" @class(['active' => request()->routeIs('users.*')])>Pengguna</a>
        @endif
    </nav>
    <main>
        @include('notices')
        @yield('content')
    </main>
@else
    @yield('content')
@endauth
</body>
</html>
