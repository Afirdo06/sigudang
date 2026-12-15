<a class="btn btn-outline-primary btn-sm" href="{{ route('materials.edit', $m) }}">Edit</a>
<form class="d-inline" method="post" action="{{ route('materials.destroy', $m) }}" onsubmit="return confirm('Hapus bahan ini?')">
    @csrf @method('delete')
    <button class="btn btn-outline-danger btn-sm">Hapus</button>
</form>
