@extends('layout')
@section('title', 'Log Aktivitas')
@section('content')
<h1 class="page-title">Log Aktivitas</h1>
<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Keterangan</th></tr></thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="text-nowrap">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td><strong>{{ $log->user->name }}</strong></td>
                        <td>{{ ucfirst($log->action) }}</td>
                        <td>{{ $log->description }}</td>
                    </tr>
                @empty
                    <tr><td class="text-center text-body-secondary py-4" colspan="4">Belum ada aktivitas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@include('pager', ['items' => $logs])
@endsection
