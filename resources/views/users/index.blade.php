@extends('layout')
@section('title', 'Pengguna')
@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h1 class="page-title mb-0">Pengguna</h1>
    <a href="{{ route('users.trashed') }}" class="btn btn-outline-secondary btn-sm">
        Pengguna Terhapus @if ($trashedCount)<span class="badge text-bg-danger ms-1">{{ $trashedCount }}</span>@endif
    </a>
</div>

<form class="card filter-card mb-3" method="get" action="{{ route('users.index') }}">
    <div class="card-body">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <label for="q" class="form-label">Cari</label>
                <input id="q" name="q" class="form-control" value="{{ request('q') }}" placeholder="Nama atau email">
            </div>
            <div class="col-6 col-md-3">
                <label for="role" class="form-label">Role</label>
                <select id="role" name="role" class="form-select">
                    <option value="">Semua</option>
                    @foreach (config('gudang.roles') as $value => $label)
                        <option value="{{ $value }}" @selected(request('role') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
                </select>
            </div>
            <div class="col-12 col-md-auto d-flex gap-2">
                <button class="btn btn-primary">Cari</button>
                <a class="btn btn-outline-secondary" href="{{ route('users.index') }}">Reset</a>
            </div>
        </div>
    </div>
</form>

<div class="table-card d-none d-md-block">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($users as $u)
                    <tr>
                        <td>
                            <strong>{{ $u->name }}</strong>
                            @if ($u->department)<br><small class="text-body-secondary">{{ $u->department }}@if ($u->title) - {{ $u->title }}@endif</small>@endif
                        </td>
                        <td>{{ $u->email }}</td>
                        <td>{{ config('gudang.roles')[$u->role] ?? $u->role }}</td>
                        <td>
                            <span class="badge {{ $u->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </td>
                        <td class="text-end text-nowrap">@include('users._actions', ['u' => $u])</td>
                    </tr>
                @empty
                    <tr><td class="text-center text-body-secondary py-4" colspan="5">Tidak ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-md-none">
    @forelse ($users as $u)
        <div class="card mb-2">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <strong>{{ $u->name }}</strong>
                    <span class="badge {{ $u->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                </div>
                <div class="small text-break">{{ $u->email }}</div>
                <div class="small text-body-secondary">
                    {{ config('gudang.roles')[$u->role] ?? $u->role }}
                    @if ($u->department) &middot; {{ $u->department }}@if ($u->title) - {{ $u->title }}@endif @endif
                </div>
                <div class="mt-2 d-flex flex-wrap gap-1">@include('users._actions', ['u' => $u])</div>
            </div>
        </div>
    @empty
        <div class="card"><div class="card-body text-center text-body-secondary">Tidak ada pengguna.</div></div>
    @endforelse
</div>

@include('pager', ['items' => $users])
@endsection
