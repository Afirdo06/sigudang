@extends('layout')
@section('title', 'Bahan')
@section('content')
<h1>Bahan</h1>
<p>
    <a href="{{ route('materials.create') }}">Tambah Bahan</a>
    @if ($trashedCount)
        &middot; <a href="{{ route('materials.trashed') }}">{{ $trashedCount }} bahan terhapus</a>
    @endif
</p>

<form class="panel" method="get" action="{{ route('materials.index') }}">
    <div class="grid">
        <label>Cari <input name="q" value="{{ request('q') }}" placeholder="Kode atau nama bahan"></label>
    </div>
    <div class="actions">
        <button>Cari</button>
        <a href="{{ route('materials.index') }}">Reset</a>
    </div>
</form>

<div class="scroll">
    <table>
        <thead>
            <tr><th>Kode</th><th>Nama Bahan</th><th>Satuan</th><th class="num">Min. Stok</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($materials as $m)
                <tr>
                    <td>{{ $m->code }}</td>
                    <td>{{ $m->name }}</td>
                    <td>{{ $m->unit }}</td>
                    <td class="num">{{ round($m->min_stock, 2) }}</td>
                    <td>
                        <a href="{{ route('materials.edit', $m) }}">Edit</a>
                        <form class="inline" method="post" action="{{ route('materials.destroy', $m) }}" onsubmit="return confirm('Hapus bahan ini?')">
                            @csrf @method('delete') <button class="plain">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td class="empty" colspan="5">Belum ada data bahan.</td></tr>
            @endforelse
        </tbody>
    </table>
    @include('pager', ['items' => $materials])
</div>
@endsection
