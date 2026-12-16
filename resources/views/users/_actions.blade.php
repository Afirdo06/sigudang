<a class="btn btn-outline-primary btn-sm" href="{{ route('users.edit', $u) }}">Edit</a>
@if (! $u->is(auth()->user()))
    <form class="d-inline" method="post" action="{{ route('users.toggle', $u) }}">
        @csrf
        <button class="btn btn-outline-secondary btn-sm">{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
    </form>
    <form class="d-inline" method="post" action="{{ route('users.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna ini?')">
        @csrf @method('delete')
        <button class="btn btn-outline-danger btn-sm">Hapus</button>
    </form>
@endif
