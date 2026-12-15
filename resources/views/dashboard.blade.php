@extends('layout')
@section('title', 'Stok')
@section('content')
@php
    $lowCount = collect($stocks)->filter(fn ($r) => $r['total'] < $r['material']->min_stock)->count();
    $totalMaterials = count($stocks);
@endphp
<h1 class="page-title">Stok Bahan</h1>
<p class="page-sub">Posisi per {{ now()->format('d/m/Y') }}, dihitung dari transaksi yang sudah disetujui.</p>

@php
    $normalCount = $totalMaterials - $lowCount;
    $lowPct = $totalMaterials ? round($lowCount / $totalMaterials * 100, 2) : 0;
@endphp
<div class="row g-3 mb-4">
    <div class="col-12 col-lg-5">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="card-title-sm">Ringkasan Stok</h2>
                <div class="d-flex align-items-center gap-4 flex-wrap justify-content-center justify-content-sm-start">
                    <div class="donut" role="img" aria-label="{{ $normalCount }} bahan normal, {{ $lowCount }} di bawah minimum"
                         style="--low: {{ $lowPct }}%; --empty: {{ $totalMaterials ? 0 : 1 }};">
                        <div class="donut-center"><strong>{{ $totalMaterials }}</strong><small>Jenis<br>Bahan</small></div>
                    </div>
                    <ul class="legend list-unstyled mb-0 flex-grow-1">
                        <li><span class="dot dot-ok"></span>Stok Normal<strong>{{ $normalCount }}</strong></li>
                        <li><span class="dot dot-low"></span>Di Bawah Minimum<strong>{{ $lowCount }}</strong></li>
                        <li>
                            <span class="dot dot-wait"></span>
                            <a class="text-reset text-decoration-none" href="{{ route('transactions.index', ['status' => 'menunggu']) }}">Menunggu Persetujuan</a>
                            <strong>{{ $pending ?? 0 }}</strong>
                        </li>
                    </ul>
                </div>
                <p class="small text-body-secondary mt-3 mb-0">Lingkaran menghitung jenis bahan. Menunggu persetujuan menghitung transaksi.</p>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-7">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="card-title-sm mb-0">Aktivitas Terbaru</h2>
                    @if (auth()->user()->hasRole('manajer', 'admin'))
                        <a class="small fw-semibold text-decoration-none" href="{{ route('logs') }}">Lihat Semua &rarr;</a>
                    @endif
                </div>
                @if ($recentLogs->isEmpty())
                    <p class="text-body-secondary mb-0">Belum ada aktivitas.</p>
                @else
                    <ul class="timeline list-unstyled mb-0">
                        @foreach ($recentLogs as $log)
                            <li>
                                <span class="tl-date">{{ $log->created_at->format('d/m/Y H:i') }}</span>
                                <span class="tl-text">{{ $log->description }}<small class="text-body-secondary"> &middot; {{ $log->user->name ?? '-' }}</small></span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="table-card d-none d-md-block">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Kode</th><th>Nama Bahan</th><th>Satuan</th>
                    @foreach ($plants as $plant)<th class="num">{{ $plant }}</th>@endforeach
                    <th class="num">Total</th><th class="num">Min. Stok</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($stocks as $row)
                    <tr @class(['table-danger' => $row['total'] < $row['material']->min_stock])>
                        <td>{{ $row['material']->code }}</td>
                        <td>
                            <strong>{{ $row['material']->name }}</strong>
                            @if ($row['total'] < $row['material']->min_stock)
                                <span class="badge text-bg-danger ms-1">Di bawah minimum</span>
                            @endif
                        </td>
                        <td>{{ $row['material']->unit }}</td>
                        @foreach ($row['plants'] as $qty)<td class="num">{{ round($qty, 2) }}</td>@endforeach
                        <td class="num"><strong>{{ round($row['total'], 2) }}</strong></td>
                        <td class="num">{{ round($row['material']->min_stock, 2) }}</td>
                    </tr>
                @empty
                    <tr><td class="text-center text-body-secondary py-4" colspan="{{ count($plants) + 5 }}">Belum ada data bahan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-md-none">
    @forelse ($stocks as $row)
        @php $low = $row['total'] < $row['material']->min_stock; @endphp
        <div @class(['card', 'mb-2', 'border-danger-subtle' => $low])>
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <strong>{{ $row['material']->name }}</strong>
                        <div class="small text-body-secondary">{{ $row['material']->code }}</div>
                    </div>
                    @if ($low)<span class="badge text-bg-danger">Di bawah minimum</span>@endif
                </div>
                <div class="d-flex align-items-baseline gap-2 mt-2">
                    <span @class(['fs-4', 'fw-bold', 'text-danger' => $low])>{{ round($row['total'], 2) }}</span>
                    <span class="text-body-secondary">{{ $row['material']->unit }} &middot; min. {{ round($row['material']->min_stock, 2) }}</span>
                </div>
                <div class="mt-2">
                    @foreach ($plants as $plant)
                        <span class="chip">{{ $plant }}: {{ round($row['plants'][$plant] ?? 0, 2) }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    @empty
        <div class="card"><div class="card-body text-center text-body-secondary">Belum ada data bahan.</div></div>
    @endforelse
</div>
<p class="small text-body-secondary mt-3">Merah berarti stok di bawah minimum.</p>
@endsection
