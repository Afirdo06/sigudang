@extends('layout')
@section('title', 'Log Aktivitas')
@section('content')
<h1>Log Aktivitas</h1>
<div class="scroll">
    <table>
        <thead><tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Keterangan</th></tr></thead>
        <tbody>
            @forelse ($logs as $log)
                <tr>
                    <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    <td><strong>{{ $log->user->name }}</strong></td>
                    <td>{{ ucfirst($log->action) }}</td>
                    <td>{{ $log->description }}</td>
                </tr>
            @empty
                <tr><td class="empty" colspan="4">Belum ada aktivitas.</td></tr>
            @endforelse
        </tbody>
    </table>
    @include('pager', ['items' => $logs])
</div>
@endsection
