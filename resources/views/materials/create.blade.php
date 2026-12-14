@extends('layout')
@section('title', 'Tambah Bahan')
@section('content')
<h1>Tambah Bahan</h1>
<p><a href="{{ route('materials.index') }}">&laquo; Kembali ke daftar bahan</a></p>

<form class="panel" method="post" action="{{ route('materials.store') }}">
    @csrf
    <div class="grid">
        <label>Kode <input name="code" value="{{ old('code') }}" maxlength="30" required></label>
        <label>Nama Bahan <input name="name" value="{{ old('name') }}" required></label>
        <label>Satuan <input name="unit" value="{{ old('unit') }}" maxlength="20" required></label>
        <label>Min. Stok <input type="number" name="min_stock" step="0.01" min="0" value="{{ old('min_stock', 0) }}" required></label>
    </div>
    <div class="actions">
        <button>Simpan</button>
        <a href="{{ route('materials.index') }}">Batal</a>
    </div>
</form>
@endsection
