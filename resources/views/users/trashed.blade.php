@extends('layout')
@section('title', 'Pengguna Terhapus')
@section('content')
<h1 class="page-title">Pengguna Terhapus</h1>
<a class="btn btn-link ps-0 mb-2" href="{{ route('users.index') }}">&laquo; Kembali ke daftar pengguna</a>

<div class="table-card d-none d-md-block">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr><th>Nama</th><th>Email</th><th>Role</th><th>Dihapus</th><th class="text-end">Aksi</th></tr>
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
                        <td class="text-nowrap">{{ $u->deleted_at->format('d/m/Y H:i') }}</td>
                        <td class="text-end">
                            <form class="d-inline" method="post" action="{{ route('users.restore', $u->id) }}">
                                @csrf
                                <button class="btn btn-outline-primary btn-sm">Pulihkan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="text-center text-body-secondary py-4" colspan="5">Tidak ada pengguna terhapus.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-md-none">
    @forelse ($users as $u)
        <div class="card mb-2">
            <div class="card-body p-3">
                <strong>{{ $u->name }}</strong>
                <div class="small text-break">{{ $u->email }}</div>
                <div class="small text-body-secondary">{{ config('gudang.roles')[$u->role] ?? $u->role }} &middot; dihapus {{ $u->deleted_at->format('d/m/Y H:i') }}</div>
                <form class="mt-2" method="post" action="{{ route('users.restore', $u->id) }}">
                    @csrf
                    <button class="btn btn-outline-primary btn-sm">Pulihkan</button>
                </form>
            </div>
        </div>
    @empty
        <div class="card"><div class="card-body text-center text-body-secondary">Tidak ada pengguna terhapus.</div></div>
    @endforelse
</div>

@include('pager', ['items' => $users])
@endsection
