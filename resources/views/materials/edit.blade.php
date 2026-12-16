@extends('layout')
@section('title', 'Edit Bahan')
@section('content')
<h1 class="page-title">Edit Bahan</h1>
<a class="btn btn-link ps-0 mb-2" href="{{ route('materials.index') }}">&laquo; Kembali ke daftar bahan</a>

<form class="card shadow-sm" method="post" action="{{ route('materials.update', $material) }}">
    @csrf @method('put')
    <div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-sm-6 col-lg-3">
                <label for="code" class="form-label">Kode</label>
                <input id="code" name="code" class="form-control" value="{{ old('code', $material->code) }}" maxlength="30" required>
            </div>
            <div class="col-12 col-sm-6 col-lg-5">
                <label for="name" class="form-label">Nama Bahan</label>
                <input id="name" name="name" class="form-control" value="{{ old('name', $material->name) }}" required>
            </div>
            <div class="col-6 col-lg-2">
                <label for="unit" class="form-label">Satuan</label>
                <input id="unit" name="unit" class="form-control" value="{{ old('unit', $material->unit) }}" maxlength="20" required>
            </div>
            <div class="col-6 col-lg-2">
                <label for="min_stock" class="form-label">Min. Stok</label>
                <input id="min_stock" type="number" name="min_stock" class="form-control" step="0.01" min="0" value="{{ old('min_stock', $material->min_stock) }}" required>
            </div>
        </div>
    </div>
    <div class="card-footer bg-transparent d-flex align-items-center gap-3">
        <button class="btn btn-primary px-4">Simpan</button>
        <a href="{{ route('materials.index') }}">Batal</a>
    </div>
</form>
@endsection
