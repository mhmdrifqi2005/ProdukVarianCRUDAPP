<!DOCTYPE html>
<html>
<head>
    <title>Edit Varian Produk</title>
</head>
<body>
    <h1>Edit Varian Produk</h1>

    <p><a href="{{ route('product-variant.index') }}">Kembali ke Daftar Varian</a></p>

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

    <form action="{{ route('product-variant.update', $variant->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="product_id">Produk</label>
            <select name="product_id" id="product_id" required>
                <option value="">Pilih produk</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ old('product_id', $variant->product_id) == $product->id ? 'selected' : '' }}>
                        {{ $product->nama_produk }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="key">Key</label>
            <input type="text" name="key" id="key" value="{{ old('key', $variant->key) }}" maxlength="50" required>
        </div>

        <div>
            <label for="value">Value</label>
            <input type="text" name="value" id="value" value="{{ old('value', $variant->value) }}" maxlength="100" required>
        </div>

        <button type="submit">Perbarui</button>
    </form>
</body>
</html>
