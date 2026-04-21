<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
</head>
<body>

    <h1>Edit Produk: {{ $produk->nama_produk }}</h1>
    <hr>

    <form action="{{ url('/produk/' . $produk->id) }}" method="POST">
        @csrf
        @method('PUT')

        <p>
            <label>Nama Produk:</label><br>
            <input type="text" name="nama_produk" value="{{ $produk->nama_produk }}" required>
        </p>

        <p>
            <label>Harga:</label><br>
            <input type="number" name="harga" value="{{ $produk->harga }}" required>
        </p>

        <p>
            <label>Stok:</label><br>
            <input type="number" name="stock" value="{{ $produk->stock }}" required>
        </p>

        <p>
            <label>Deskripsi:</label><br>
            <textarea name="deskripsi" rows="4" required>{{ $produk->deskripsi }}</textarea>
        </p>

        <button type="submit">Update Produk</button>
        <a href="/produk">Batal</a>
        
    </form>

</body>
</html>