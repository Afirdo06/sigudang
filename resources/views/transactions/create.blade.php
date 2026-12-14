@extends('layout')
@section('title', 'Bahan '.ucfirst($type))
@section('content')
<h1>Bahan {{ ucfirst($type) }}</h1>
<form class="panel" method="post" action="{{ route('transactions.store') }}">
    @csrf
    <input type="hidden" name="type" value="{{ $type }}">
    <div class="grid">
        <label>Bahan
            <select name="material_id" required>
                <option value="">Pilih bahan</option>
                @foreach ($materials as $m)
                    <option value="{{ $m->id }}" @selected(old('material_id') == $m->id)>{{ $m->code }} - {{ $m->name }} ({{ $m->unit }})</option>
                @endforeach
            </select>
        </label>
        <label>Plant
            <select name="plant" required>
                @foreach (config('gudang.plants') as $plant)
                    <option @selected(old('plant') === $plant)>{{ $plant }}</option>
                @endforeach
            </select>
        </label>
        <label>Jumlah <input type="number" name="quantity" step="0.01" min="0.01" value="{{ old('quantity') }}" required></label>
        <label>Tanggal <input type="date" name="date" max="{{ now()->toDateString() }}" value="{{ old('date', now()->toDateString()) }}" required></label>
        <label>{{ $type === 'masuk' ? 'Supplier' : 'Tujuan / customer' }} <input name="party" value="{{ old('party') }}" required></label>
        <label>Nomor batch <input name="batch_no" value="{{ old('batch_no') }}"></label>
        @if ($type === 'masuk')
            <label>Tanggal kedaluwarsa <input type="date" name="expiry_date" value="{{ old('expiry_date') }}"></label>
        @endif
        <label>Keterangan <input name="note" value="{{ old('note') }}"></label>
    </div>
    <div class="actions">
        <button>Simpan</button>
        <a href="{{ route('transactions.index') }}">Batal</a>
    </div>
</form>
@endsection
