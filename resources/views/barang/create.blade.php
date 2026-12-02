<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>
</head>
<body>

    <h1>Form Tambah Barang</h1>

    <form action="/barang" method="POST">
        @csrf

        <label>Kode Barang</label>
        <input type="text" name="kode_barang"
            value="{{ old('kode_barang') }}">
        @error('kode_barang')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Nama Barang</label>
        <input type="text" name="nama_barang"
            value="{{ old('nama_barang') }}">
        @error('nama_barang')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Kategori Barang</label>
        <select name="kategori_barang">
            <option value="">Pilih Kategori</option>
            <option value="Elektronik">Elektronik</option>
            <option value="Alat Tulis">Alat Tulis</option>
            <option value="Perabotan">Perabotan</option>
            <option value="Pakaian">Pakaian</option>
            <option value="Lainnya">Lainnya</option>
        </select>

        @error('kategori_barang')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Status</label>
        <select name="status">
            <option value="">Pilih Status</option>
            <option value="Aktif">Aktif</option>
            <option value="Tidak Aktif">Tidak Aktif</option>
        </select>

        @error('status')
            <p style="color red">{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Simpan</button>

        <a href="/barang">Kembali</a>

    </form>

</body>
</html>