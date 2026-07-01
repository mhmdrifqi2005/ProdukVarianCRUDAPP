<!DOCTYPE html>
<html>

<head>
    <title>Detail Produk</title>
</head>

<body>
    <h1>Detail Produk</h1>

    <p><a href="{{ route('product.index') }}">Kembali ke Daftar Produk</a></p>

    <div>
        <p><strong>ID:</strong> {{ $product->id }}</p>
        <p><strong>Nama Produk:</strong> {{ $product->nama_produk }}</p>
        <p><strong>Harga:</strong> {{ $product->harga }}</p>
        <p><strong>Stok:</strong> {{ $product->stok }}</p>
    </div>
</body>

</html>