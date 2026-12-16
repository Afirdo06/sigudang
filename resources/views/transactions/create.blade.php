@extends('layout')
@section('title', 'Bahan '.ucfirst($type))
@section('content')
<h1 class="page-title">Bahan {{ ucfirst($type) }}</h1>
<form class="card shadow-sm" method="post" action="{{ route('transactions.store') }}">
    @csrf
    <input type="hidden" name="type" value="{{ $type }}">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label for="material_id" class="form-label">Bahan</label>
                <select id="material_id" name="material_id" class="form-select" required>
                    <option value="">Pilih bahan</option>
                    @foreach ($materials as $m)
                        <option value="{{ $m->id }}" @selected(old('material_id') == $m->id)>{{ $m->code }} - {{ $m->name }} ({{ $m->unit }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-6">
                <label for="plant" class="form-label">Plant</label>
                <select id="plant" name="plant" class="form-select" required>
                    @foreach (config('gudang.plants') as $plant)
                        <option @selected(old('plant') === $plant)>{{ $plant }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="quantity" class="form-label">Jumlah</label>
                <input id="quantity" type="number" name="quantity" class="form-control" step="0.01" min="0.01" value="{{ old('quantity') }}" required>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="date" class="form-label">Tanggal</label>
                <input id="date" type="date" name="date" class="form-control" max="{{ now()->toDateString() }}" value="{{ old('date', now()->toDateString()) }}" required>
            </div>
            <div class="col-12 col-md-4">
                <label for="party" class="form-label">{{ $type === 'masuk' ? 'Supplier' : 'Tujuan / customer' }}</label>
                <input id="party" name="party" class="form-control" value="{{ old('party') }}" required>
            </div>
            <div class="col-12 col-sm-6 {{ $type === 'masuk' ? 'col-md-4' : 'col-md-6' }}">
                <label for="batch_no" class="form-label">Nomor batch</label>
                <input id="batch_no" name="batch_no" class="form-control" value="{{ old('batch_no') }}">
            </div>
            @if ($type === 'masuk')
                <div class="col-12 col-sm-6 col-md-4">
                    <label for="expiry_date" class="form-label">Tanggal kedaluwarsa</label>
                    <input id="expiry_date" type="date" name="expiry_date" class="form-control" value="{{ old('expiry_date') }}">
                </div>
            @endif
            <div class="col-12 {{ $type === 'masuk' ? 'col-md-4' : 'col-md-6' }}">
                <label for="note" class="form-label">Keterangan</label>
                <input id="note" name="note" class="form-control" value="{{ old('note') }}">
            </div>
        </div>
    </div>
    <div class="card-footer bg-transparent d-flex align-items-center gap-3">
        <button class="btn btn-primary px-4">Simpan</button>
        <a href="{{ route('transactions.index') }}">Batal</a>
    </div>
</form>
@endsection
