@extends('layout')
@section('title', 'Edit Pengguna')
@section('content')
<h1 class="page-title">Edit Pengguna</h1>
<a class="btn btn-link ps-0 mb-2" href="{{ route('users.index') }}">&laquo; Kembali ke daftar pengguna</a>

<form class="card shadow-sm mb-4" method="post" action="{{ route('users.update', $user) }}">
    @csrf @method('put')
    <div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label for="name" class="form-label">Nama</label>
                <input id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="col-12 col-md-6">
                <label for="email" class="form-label">Email</label>
                <input id="email" type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            </div>
            <div class="col-12 col-md-4">
                @if ($user->is(auth()->user()))
                    <label for="role_view" class="form-label">Role</label>
                    <input id="role_view" class="form-control" value="{{ config('gudang.roles')[$user->role] ?? $user->role }}" disabled>
                    <input type="hidden" name="role" value="{{ $user->role }}">
                @else
                    <label for="role" class="form-label">Role</label>
                    <select id="role" name="role" class="form-select">
                        @foreach (config('gudang.roles') as $value => $label)
                            <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                @endif
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="department" class="form-label">Departemen</label>
                <input id="department" name="department" class="form-control" value="{{ old('department', $user->department) }}">
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="title" class="form-label">Jabatan</label>
                <input id="title" name="title" class="form-control" value="{{ old('title', $user->title) }}">
            </div>
        </div>
    </div>
    <div class="card-footer bg-transparent d-flex align-items-center gap-3">
        <button class="btn btn-primary px-4">Simpan</button>
        <a href="{{ route('users.index') }}">Batal</a>
    </div>
</form>

<h2 class="h6 fw-semibold mb-2">Reset Password</h2>
<form class="card shadow-sm" method="post" action="{{ route('users.password', $user) }}">
    @csrf
    <div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label for="password" class="form-label">Password baru</label>
                <input id="password" type="password" name="password" class="form-control" minlength="8" autocomplete="new-password" required>
            </div>
            <div class="col-12 col-md-6">
                <label for="password_confirmation" class="form-label">Ulangi password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" minlength="8" autocomplete="new-password" required>
            </div>
        </div>
    </div>
    <div class="card-footer bg-transparent">
        <button class="btn btn-outline-primary">Reset Password</button>
    </div>
</form>
@endsection
