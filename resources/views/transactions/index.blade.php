@extends('layout')
@section('title', 'Transaksi')
@section('content')
@php
    $typeBadge = ['masuk' => 'bg-primary-subtle text-primary-emphasis', 'keluar' => 'bg-secondary-subtle text-secondary-emphasis'];
@endphp
<h1 class="page-title">Transaksi</h1>

<ul class="nav nav-pills mb-3 flex-wrap gap-1">
    @foreach (['' => 'Semua', 'menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'] as $value => $label)
        <li class="nav-item">
            <a href="{{ route('transactions.index', $value ? ['status' => $value] : []) }}" @class(['nav-link', 'py-1', 'active' => request('status', '') === $value])>{{ $label }}</a>
        </li>
    @endforeach
</ul>

{{-- Tabel untuk layar lebar (xl ke atas); kolomnya banyak sehingga tablet memakai kartu --}}
<div class="table-card d-none d-xl-block">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr><th>#</th><th>Tanggal</th><th>Jenis</th><th>Bahan</th><th class="num">Jumlah</th><th>Plant</th><th>Supplier / Tujuan</th><th>Oleh</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse ($transactions as $t)
                    <tr>
                        <td class="text-body-secondary">{{ $t->id }}</td>
                        <td class="text-nowrap">{{ $t->date->format('d/m/Y') }}</td>
                        <td><span class="badge {{ $typeBadge[$t->type] ?? 'text-bg-secondary' }}">{{ ucfirst($t->type) }}</span></td>
                        <td>
                            <strong>{{ $t->material->name }}</strong>
                            @if ($t->batch_no)<br><small class="text-body-secondary">Batch {{ $t->batch_no }}</small>@endif
                            @if ($t->expiry_date)<br><small class="text-body-secondary">Exp {{ $t->expiry_date->format('d/m/Y') }}</small>@endif
                            @if ($t->note)<br><small class="text-body-secondary">{{ $t->note }}</small>@endif
                        </td>
                        <td class="num">{{ $t->quantity }} {{ $t->material->unit }}</td>
                        <td>{{ $t->plant }}</td>
                        <td>{{ $t->party }}</td>
                        <td>{{ $t->user->name }}</td>
                        <td>@include('transactions._status', ['t' => $t])</td>
                    </tr>
                @empty
                    <tr><td class="text-center text-body-secondary py-4" colspan="9">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Kartu untuk HP dan tablet: satu kolom di HP, dua kolom di tablet --}}
<div class="d-xl-none row g-2">
    @forelse ($transactions as $t)
        <div class="col-12 col-md-6">
        <div class="card h-100">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <span class="badge {{ $typeBadge[$t->type] ?? 'text-bg-secondary' }}">{{ ucfirst($t->type) }}</span>
                        <strong class="ms-1">{{ $t->material->name }}</strong>
                    </div>
                    <small class="text-body-secondary text-nowrap">#{{ $t->id }}</small>
                </div>
                <div class="fs-5 fw-semibold mt-1">{{ $t->quantity }} {{ $t->material->unit }}</div>
                <dl class="row small mb-2 mt-1 g-0">
                    <dt class="col-5 fw-normal text-body-secondary">Tanggal</dt><dd class="col-7 mb-0">{{ $t->date->format('d/m/Y') }}</dd>
                    <dt class="col-5 fw-normal text-body-secondary">Plant</dt><dd class="col-7 mb-0">{{ $t->plant }}</dd>
                    <dt class="col-5 fw-normal text-body-secondary">{{ $t->type === 'masuk' ? 'Supplier' : 'Tujuan' }}</dt><dd class="col-7 mb-0">{{ $t->party }}</dd>
                    <dt class="col-5 fw-normal text-body-secondary">Oleh</dt><dd class="col-7 mb-0">{{ $t->user->name }}</dd>
                    @if ($t->batch_no)<dt class="col-5 fw-normal text-body-secondary">Batch</dt><dd class="col-7 mb-0">{{ $t->batch_no }}</dd>@endif
                    @if ($t->expiry_date)<dt class="col-5 fw-normal text-body-secondary">Kedaluwarsa</dt><dd class="col-7 mb-0">{{ $t->expiry_date->format('d/m/Y') }}</dd>@endif
                    @if ($t->note)<dt class="col-5 fw-normal text-body-secondary">Keterangan</dt><dd class="col-7 mb-0">{{ $t->note }}</dd>@endif
                </dl>
                @include('transactions._status', ['t' => $t])
            </div>
        </div>
        </div>
    @empty
        <div class="col-12"><div class="card"><div class="card-body text-center text-body-secondary">Belum ada transaksi.</div></div></div>
    @endforelse
</div>

@include('pager', ['items' => $transactions])
@endsection
