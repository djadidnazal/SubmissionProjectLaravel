<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang</title>
</head>
<body>

    <h1>Data Barang</h1>

    <a href="/barang/create">Tambah Barang</a>

    <br><br>
    
    @if (session('success'))

        <p style="color:green">
            {{ session('success') }}
        </p>
    @endif

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Kategori Barang</th>
            <th>Status</th>
            <th>Tanggal Dibuat</th>
        </tr>

    @foreach($barangs as $barang)
    <tr>
        <td>{{ $loop->iteration }}</td>

        <td>{{ $barang->kode_barang }}</td>

        <td>{{ $barang->nama_barang }}</td>

        <td>{{ $barang->kategori_barang }}</td>

        <td>
            @if ($barang->status == 'Aktif')
                <span style="color:green">
                    Aktif
                </span>
            @else
                <span style="color:red">
                    Tidak Aktif
                </span>
            @endif
        </td>

        <td>
            {{ $barang->created_at->format('d-m-Y H:i') }}
        </td>
    </tr>
    @endforeach
    </table>

</body>
</html>