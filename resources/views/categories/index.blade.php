<!DOCTYPE html>
<html>
<head>
    <title>Daftar Kategori</title>
</head>
<body>

<h1>Daftar Kategori</h1>

<a href="{{ route('categories.create') }}">
    Tambah Kategori
</a>

<table border="1" cellpadding="10">
    <tr>
        <th>#</th>
        <th>Nama Kategori</th>
        <th>Aksi</th>
    </tr>

    @forelse ($categories as $category)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $category->name }}</td>
        <td>
            <form action="{{ route('categories.destroy', $category->id) }}"
                  method="POST">

                @csrf
                @method('DELETE')

                <button type="submit">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="3">
            Data kategori tidak tersedia.
        </td>
    </tr>
    @endforelse

</table>

</body>
</html>