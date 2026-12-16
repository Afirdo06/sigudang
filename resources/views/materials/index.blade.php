@extends('layout')
@section('title', 'Bahan')
@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h1 class="page-title mb-0">Bahan</h1>
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('materials.trashed') }}" class="btn btn-outline-secondary btn-sm">
            Bahan Terhapus @if ($trashedCount)<span class="badge text-bg-danger ms-1">{{ $trashedCount }}</span>@endif
        </a>
        <a class="btn btn-primary btn-sm" href="{{ route('materials.create') }}">+ Tambah Bahan</a>
    </div>
</div>

<form class="card filter-card mb-3" method="get" action="{{ route('materials.index') }}">
    <div class="card-body">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-6">
                <label for="q" class="form-label">Cari</label>
                <input id="q" name="q" class="form-control" value="{{ request('q') }}" placeholder="Kode atau nama bahan">
            </div>
            <div class="col-12 col-md-auto d-flex gap-2">
                <button class="btn btn-primary">Cari</button>
                <a class="btn btn-outline-secondary" href="{{ route('materials.index') }}">Reset</a>
            </div>
        </div>
    </div>
</form>

{{-- Tabel untuk layar sedang ke atas --}}
<div class="table-card d-none d-md-block">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr><th>Kode</th><th>Nama Bahan</th><th>Satuan</th><th class="num">Min. Stok</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($materials as $m)
                    <tr>
                        <td>{{ $m->code }}</td>
                        <td><strong>{{ $m->name }}</strong></td>
                        <td>{{ $m->unit }}</td>
                        <td class="num">{{ round($m->min_stock, 2) }}</td>
                        <td class="text-end text-nowrap">@include('materials._actions', ['m' => $m])</td>
                    </tr>
                @empty
                    <tr><td class="text-center text-body-secondary py-4" colspan="5">Belum ada data bahan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-md-none">
    @forelse ($materials as $m)
        <div class="card mb-2">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <strong>{{ $m->name }}</strong>
                    <span class="badge bg-primary-subtle text-primary-emphasis">{{ $m->code }}</span>
                </div>
                <div class="small text-body-secondary mt-1">Satuan {{ $m->unit }} &middot; Min. stok {{ round($m->min_stock, 2) }}</div>
                <div class="mt-2">@include('materials._actions', ['m' => $m])</div>
            </div>
        </div>
    @empty
        <div class="card"><div class="card-body text-center text-body-secondary">Belum ada data bahan.</div></div>
    @endforelse
</div>

@include('pager', ['items' => $materials])
@endsection
