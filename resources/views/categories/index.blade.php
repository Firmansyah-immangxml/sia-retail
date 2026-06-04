<h2>Data Kategori</h2>

<a href="{{ route('categories.create') }}">
    Tambah Kategori
</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nama Kategori</th>
    </tr>

    @foreach($categories as $category)
    <tr>
        <td>{{ $category->id }}</td>
        <td>{{ $category->nama_kategori }}</td>
    </tr>
    @endforeach
</table>