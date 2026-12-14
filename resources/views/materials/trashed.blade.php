@extends('layout')
@section('title', 'Bahan Terhapus')
@section('content')
<h1>Bahan Terhapus</h1>
<p><a href="{{ route('materials.index') }}">&laquo; Kembali ke daftar bahan</a></p>

<div class="scroll">
    <table>
        <thead>
            <tr><th>Kode</th><th>Nama Bahan</th><th>Satuan</th><th class="num">Min. Stok</th><th>Dihapus</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($materials as $m)
                <tr>
                    <td>{{ $m->code }}</td>
                    <td>{{ $m->name }}</td>
                    <td>{{ $m->unit }}</td>
                    <td class="num">{{ round($m->min_stock, 2) }}</td>
                    <td>{{ $m->deleted_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <form class="inline" method="post" action="{{ route('materials.restore', $m->id) }}">
                            @csrf <button>Pulihkan</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td class="empty" colspan="6">Tidak ada bahan terhapus.</td></tr>
            @endforelse
        </tbody>
    </table>
    @include('pager', ['items' => $materials])
</div>
@endsection
