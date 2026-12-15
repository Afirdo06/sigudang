@extends('layout')
@section('title', 'Bahan Terhapus')
@section('content')
<h1 class="page-title">Bahan Terhapus</h1>
<a class="btn btn-link ps-0 mb-2" href="{{ route('materials.index') }}">&laquo; Kembali ke daftar bahan</a>

<div class="table-card d-none d-md-block">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr><th>Kode</th><th>Nama Bahan</th><th>Satuan</th><th class="num">Min. Stok</th><th>Dihapus</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($materials as $m)
                    <tr>
                        <td>{{ $m->code }}</td>
                        <td>{{ $m->name }}</td>
                        <td>{{ $m->unit }}</td>
                        <td class="num">{{ round($m->min_stock, 2) }}</td>
                        <td class="text-nowrap">{{ $m->deleted_at->format('d/m/Y H:i') }}</td>
                        <td class="text-end">
                            <form class="d-inline" method="post" action="{{ route('materials.restore', $m->id) }}">
                                @csrf
                                <button class="btn btn-outline-primary btn-sm">Pulihkan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="text-center text-body-secondary py-4" colspan="6">Tidak ada bahan terhapus.</td></tr>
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
                <div class="small text-body-secondary mt-1">Dihapus {{ $m->deleted_at->format('d/m/Y H:i') }}</div>
                <form class="mt-2" method="post" action="{{ route('materials.restore', $m->id) }}">
                    @csrf
                    <button class="btn btn-outline-primary btn-sm">Pulihkan</button>
                </form>
            </div>
        </div>
    @empty
        <div class="card"><div class="card-body text-center text-body-secondary">Tidak ada bahan terhapus.</div></div>
    @endforelse
</div>

@include('pager', ['items' => $materials])
@endsection
