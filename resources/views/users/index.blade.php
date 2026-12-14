@extends('layout')
@section('title', 'Pengguna')
@section('content')
<h1>Pengguna</h1>
@if ($trashedCount)
    <p><a href="{{ route('users.trashed') }}">{{ $trashedCount }} pengguna terhapus</a></p>
@endif

<form class="panel" method="get" action="{{ route('users.index') }}">
    <div class="grid">
        <label>Cari <input name="q" value="{{ request('q') }}" placeholder="Nama atau email"></label>
        <label>Role
            <select name="role">
                <option value="">Semua</option>
                @foreach (config('gudang.roles') as $value => $label)
                    <option value="{{ $value }}" @selected(request('role') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label>Status
            <select name="status">
                <option value="">Semua</option>
                <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
            </select>
        </label>
    </div>
    <div class="actions">
        <button>Cari</button>
        <a href="{{ route('users.index') }}">Reset</a>
    </div>
</form>

<div class="scroll">
    <table>
        <thead>
            <tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($users as $u)
                <tr>
                    <td>
                        <strong>{{ $u->name }}</strong>
                        @if ($u->department)<br><small>{{ $u->department }}@if ($u->title) - {{ $u->title }}@endif</small>@endif
                    </td>
                    <td>{{ $u->email }}</td>
                    <td>{{ config('gudang.roles')[$u->role] ?? $u->role }}</td>
                    <td>{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    <td>
                        <a href="{{ route('users.edit', $u) }}">Edit</a>
                        @if (! $u->is(auth()->user()))
                            <form class="inline" method="post" action="{{ route('users.toggle', $u) }}">
                                @csrf <button class="plain">{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                            </form>
                            <form class="inline" method="post" action="{{ route('users.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                                @csrf @method('delete') <button class="plain">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td class="empty" colspan="5">Tidak ada pengguna.</td></tr>
            @endforelse
        </tbody>
    </table>
    @include('pager', ['items' => $users])
</div>
@endsection
