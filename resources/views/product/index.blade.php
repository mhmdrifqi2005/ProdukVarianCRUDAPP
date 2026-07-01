<!DOCTYPE html>
<html>
<head>
    <title>Daftar Produk</title>
</head>
<body>
    <h1>Daftar Produk</h1>

    <p><a href="{{ route('product.create') }}">Tambah Produk Baru</a></p>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if($product->isEmpty())
        <p>Tidak ada produk.</p>
    @else
        <table border="1" cellpadding="5" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($product as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->nama_produk }}</td>
                        <td>{{ $item->harga }}</td>
                        <td>{{ $item->stok }}</td>
                        <td>
                            <a href="{{ route('product.show', $item->id) }}">Lihat</a> |
                            <a href="{{ route('product.edit', $item->id) }}">Edit</a> |
                            <form action="{{ route('product.destroy', $item->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
