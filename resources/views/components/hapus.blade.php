@props(['action'])

<form action="{{ $action }}" method="POST" class="d-inline"
    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
</form>