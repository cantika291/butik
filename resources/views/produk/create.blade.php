<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
</head>
<body>
    <h2>Tambah Produk Baru</h2>
    <hr>
    
    <form action="{{ route('produk.store') }}" method="POST">
        @csrf <div>
            <label>Nama Produk:</label><br>
            <input type="text" name="nama_produk" required>
        </div><br>

        <div>
            <label>Harga:</label><br>
            <input type="number" name="harga" required>
        </div><br>

        <div>
            <label>Stok:</label><br>
            <input type="number" name="stock" required>
        </div><br>

        <div>
            <label>Deskripsi:</label><br>
            <textarea name="deskripsi" required></textarea>
        </div><br>

        <button type="submit">Simpan Produk</button>
        <a href="/">Batal</a>
    </form>
</body>
</html>