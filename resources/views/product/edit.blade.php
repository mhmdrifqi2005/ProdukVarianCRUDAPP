<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
</head>
<body>
    <h1>Edit Produk</h1>

    <p><a href="{{ route('product.index') }}">Kembali ke Daftar Produk</a></p>

    @if($errors->any())
        <div>
            <p>Terjadi kesalahan:</p>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('product.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="nama_produk">Nama Produk</label>
            <input type="text" name="nama_produk" id="nama_produk" value="{{ old('nama_produk', $product->nama_produk) }}" maxlength="50" required>
        </div>

        <div>
            <label for="harga">Harga</label>
            <input type="text" name="harga" id="harga" value="{{ old('harga', $product->harga) }}" required>
        </div>

        <div>
            <label for="stok">Stok</label>
            <input type="number" name="stok" id="stok" value="{{ old('stok', $product->stok) }}" required>
        </div>

        <button type="submit">Perbarui</button>
    </form>
</body>
</html>
