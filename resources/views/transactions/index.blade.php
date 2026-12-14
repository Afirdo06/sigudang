@extends('layout')
@section('title', 'Transaksi')
@section('content')
<h1>Transaksi</h1>
<div class="filter">
    @foreach (['' => 'Semua', 'menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'] as $value => $label)
        <a href="{{ route('transactions.index', $value ? ['status' => $value] : []) }}" @class(['active' => request('status', '') === $value])>{{ $label }}</a>
    @endforeach
</div>
<div class="scroll">
    <table>
        <thead>
            <tr><th>#</th><th>Tanggal</th><th>Jenis</th><th>Bahan</th><th class="num">Jumlah</th><th>Plant</th><th>Supplier / Tujuan</th><th>Oleh</th><th>Status</th></tr>
        </thead>
        <tbody>
            @forelse ($transactions as $t)
                <tr>
                    <td class="muted">{{ $t->id }}</td>
                    <td>{{ $t->date->format('d/m/Y') }}</td>
                    <td><span class="{{ $t->type }}">{{ ucfirst($t->type) }}</span></td>
                    <td>
                        <strong>{{ $t->material->name }}</strong>
                        @if ($t->batch_no)<br><small>Batch {{ $t->batch_no }}</small>@endif
                        @if ($t->expiry_date)<br><small>Exp {{ $t->expiry_date->format('d/m/Y') }}</small>@endif
                        @if ($t->note)<br><small>{{ $t->note }}</small>@endif
                    </td>
                    <td class="num">{{ $t->quantity }} {{ $t->material->unit }}</td>
                    <td>{{ $t->plant }}</td>
                    <td>{{ $t->party }}</td>
                    <td>{{ $t->user->name }}</td>
                    <td>
                        <span class="{{ $t->status }}">{{ ucfirst($t->status) }}</span>
                        @if ($t->approver)<br><small>oleh {{ $t->approver->name }}</small>@endif
                        @if ($t->reject_reason)<br><small>Alasan: {{ $t->reject_reason }}</small>@endif
                        @if ($t->status === 'menunggu' && auth()->user()->role === 'manajer')
                            <form class="inline" method="post" action="{{ route('transactions.approve', $t) }}">
                                @csrf <button >Setujui</button>
                            </form>
                            <form class="inline" method="post" action="{{ route('transactions.reject', $t) }}">
                                @csrf <input name="reject_reason" placeholder="Alasan tolak" aria-label="Alasan tolak" required> <button class="plain">Tolak</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td class="empty" colspan="9">Belum ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
    @include('pager', ['items' => $transactions])
</div>
@endsection
