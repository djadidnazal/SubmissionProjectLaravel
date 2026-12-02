<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Jurusan</title>
</head>
<body>
    <h1>Ubah Data Jurusan</h1>
    <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label>Kode Jurusan</label>
            <input type="text" name="kode" value="{{ old('kode', $jurusan->kode) }}">
            @error('kode')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="jenjang">Jenjang</label>
            <select name="jenjang" id="jenjang">
                <option value="">Pilih Jenjang</option>
                <option value="S1" {{ old('jenjang', $jurusan->jenjang) == 'S1' ? 'selected' : '' }}>S1</option>
                <option value="S2" {{ old('jenjang', $jurusan->jenjang) == 'S2' ? 'selected' : '' }}>S2</option>
                <option value="S3" {{ old('jenjang', $jurusan->jenjang) == 'S3' ? 'selected' : '' }}>S3</option>
            </select>
        </div>
        <div>
            <label for="akreditasi">Akreditasi</label>
            <select name="akreditasi" id="akreditasi">
                <option value="">Pilih Akreditasi</option>
                <option value="Unggul" {{ old('akreditasi', $jurusan->akreditasi) == 'Unggul' ? 'selected' : '' }}>Unggul</option>
                <option value="Terakreditasi" {{ old('akreditasi', $jurusan->akreditasi) == 'Terakreditasi' ? 'selected' : '' }}>Terakreditasi</option>
            </select>
        </div>
        <div>
            <label>Nama Jurusan</label>
            <input type="text" name="nama" value="{{ old('nama', $jurusan->nama) }}">
            @error('nama')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="keterangan">Keterangan</label>
            <TextArea name="keterangan">{{ old('keterangan', $jurusan->keterangan) }}</TextArea>
        </div>
        <button type="submit">
            Simpan Perubahan
        </button>
        <a href="{{ route('jurusan.index') }}">
            Batal
        </a>
    </form>
</body>
</html>