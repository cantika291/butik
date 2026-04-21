<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Butik Aksara</title>
</head>
<body>

    <h1>Butik Aksara</h1>

    <a href="/produk/create">+ Tambah Produk</a>
    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Nomor</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produks as $key => $p)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $p->nama_produk }}</td>
                <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                <td>{{ $p->stock }}</td>
                <td>{{ $p->deskripsi }}</td>
                <td>
                    <a href="/produk/{{ $p->id }}/edit">Edit</a>
                    
                    | 

                    <form action="{{ url('/produk/' . $p->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin mau hapus?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>