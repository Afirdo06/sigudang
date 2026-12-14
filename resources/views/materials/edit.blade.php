@extends('layout')
@section('title', 'Edit Bahan')
@section('content')
<h1>Edit Bahan</h1>
<p><a href="{{ route('materials.index') }}">&laquo; Kembali ke daftar bahan</a></p>

<form class="panel" method="post" action="{{ route('materials.update', $material) }}">
    @csrf @method('put')
    <div class="grid">
        <label>Kode <input name="code" value="{{ old('code', $material->code) }}" maxlength="30" required></label>
        <label>Nama Bahan <input name="name" value="{{ old('name', $material->name) }}" required></label>
        <label>Satuan <input name="unit" value="{{ old('unit', $material->unit) }}" maxlength="20" required></label>
        <label>Min. Stok <input type="number" name="min_stock" step="0.01" min="0" value="{{ old('min_stock', $material->min_stock) }}" required></label>
    </div>
    <div class="actions">
        <button>Simpan</button>
        <a href="{{ route('materials.index') }}">Batal</a>
    </div>
</form>
@endsection
