@extends('layout')
@section('title', 'Stok')
@section('content')
<h1>Stok Bahan per {{ now()->format('d/m/Y') }}</h1>
@if ($pending)
    <p><a href="{{ route('transactions.index', ['status' => 'menunggu']) }}">{{ $pending }} transaksi belum disetujui</a></p>
@endif

<div class="scroll">
    <table>
        <thead>
            <tr>
                <th>Kode</th><th>Nama Bahan</th><th>Satuan</th>
                @foreach ($plants as $plant)<th class="num">{{ $plant }}</th>@endforeach
                <th class="num">Total</th><th class="num">Min. Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($stocks as $row)
                <tr @class(['low' => $row['total'] < $row['material']->min_stock])>
                    <td>{{ $row['material']->code }}</td>
                    <td>{{ $row['material']->name }}</td>
                    <td>{{ $row['material']->unit }}</td>
                    @foreach ($row['plants'] as $qty)<td class="num">{{ round($qty, 2) }}</td>@endforeach
                    <td class="num"><strong>{{ round($row['total'], 2) }}</strong></td>
                    <td class="num">{{ round($row['material']->min_stock, 2) }}</td>
                </tr>
            @empty
                <tr><td class="empty" colspan="{{ count($plants) + 5 }}">Belum ada data bahan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<p><small>Baris merah: stok di bawah minimum.</small></p>
@endsection
