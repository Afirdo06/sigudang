@extends('layout')
@section('title', 'Edit Pengguna')
@section('content')
<h1>Edit Pengguna</h1>
<p><a href="{{ route('users.index') }}">&laquo; Kembali ke daftar pengguna</a></p>

<form class="panel" method="post" action="{{ route('users.update', $user) }}">
    @csrf @method('put')
    <div class="grid">
        <label>Nama <input name="name" value="{{ old('name', $user->name) }}" required></label>
        <label>Email <input type="email" name="email" value="{{ old('email', $user->email) }}" required></label>
        @if ($user->is(auth()->user()))
            <label>Role <input value="{{ config('gudang.roles')[$user->role] ?? $user->role }}" disabled></label>
            <input type="hidden" name="role" value="{{ $user->role }}">
        @else
            <label>Role
                <select name="role">
                    @foreach (config('gudang.roles') as $value => $label)
                        <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
        @endif
        <label>Departemen <input name="department" value="{{ old('department', $user->department) }}"></label>
        <label>Jabatan <input name="title" value="{{ old('title', $user->title) }}"></label>
    </div>
    <div class="actions">
        <button>Simpan</button>
        <a href="{{ route('users.index') }}">Batal</a>
    </div>
</form>

<h2>Reset Password</h2>
<form class="panel" method="post" action="{{ route('users.password', $user) }}">
    @csrf
    <div class="grid">
        <label>Password baru <input type="password" name="password" minlength="8" autocomplete="new-password" required></label>
        <label>Ulangi password <input type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required></label>
    </div>
    <div class="actions">
        <button>Reset Password</button>
    </div>
</form>
@endsection
