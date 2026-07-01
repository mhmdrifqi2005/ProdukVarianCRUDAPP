<!DOCTYPE html>
<html>

<head>
    <title>Detail Varian Produk</title>
</head>

<body>
    <h1>Detail Varian Produk</h1>

    <p><a href="{{ route('product-variant.index') }}">Kembali ke Daftar Varian</a></p>

    <div>
        <p><strong>ID:</strong> {{ $variant->id }}</p>
        <p><strong>Produk:</strong> {{ $variant->product->nama_produk ?? '-' }}</p>
        <p><strong>Key:</strong> {{ $variant->key }}</p>
        <p><strong>Value:</strong> {{ $variant->value }}</p>
        <p><strong>Dibuat:</strong> {{ $variant->created_at }}</p>
        <p><strong>Diperbarui:</strong> {{ $variant->updated_at }}</p>
    </div>
</body>

</html>