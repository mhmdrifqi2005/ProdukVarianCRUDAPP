<!DOCTYPE html>
<html>
<head>
    <title>Daftar Varian Produk</title>
</head>
<body>
    <h1>Daftar Varian Produk</h1>

    <p><a href="{{ route('product-variant.create') }}">Tambah Varian Baru</a></p>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if($variants->isEmpty())
        <p>Tidak ada varian produk.</p>
    @else
        <table border="1" cellpadding="5" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Produk</th>
                    <th>Key</th>
                    <th>Value</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($variants as $variant)
                    <tr>
                        <td>{{ $variant->id }}</td>
                        <td>{{ $variant->product->nama_produk ?? '-' }}</td>
                        <td>{{ $variant->key }}</td>
                        <td>{{ $variant->value }}</td>
                        <td>
                            <a href="{{ route('product-variant.show', $variant->id) }}">Lihat</a> |
                            <a href="{{ route('product-variant.edit', $variant->id) }}">Edit</a> |
                            <form action="{{ route('product-variant.destroy', $variant->id) }}" method="POST" style="display:inline;">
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
