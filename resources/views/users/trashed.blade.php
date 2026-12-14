@extends('layout')
@section('title', 'Pengguna Terhapus')
@section('content')
<h1>Pengguna Terhapus</h1>
<p><a href="{{ route('users.index') }}">&laquo; Kembali ke daftar pengguna</a></p>

<div class="scroll">
    <table>
        <thead>
            <tr><th>Nama</th><th>Email</th><th>Role</th><th>Dihapus</th><th>Aksi</th></tr>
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
                    <td>{{ $u->deleted_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <form class="inline" method="post" action="{{ route('users.restore', $u->id) }}">
                            @csrf <button>Pulihkan</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td class="empty" colspan="5">Tidak ada pengguna terhapus.</td></tr>
            @endforelse
        </tbody>
    </table>
    @include('pager', ['items' => $users])
</div>
@endsection
