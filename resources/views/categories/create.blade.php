<form action="{{ route('categories.store') }}" method="POST">
    @csrf

    <label>Nama Kategori</label>
    <input type="text" name="name">

    <button type="submit">
        Simpan Kategori
    </button>
</form>