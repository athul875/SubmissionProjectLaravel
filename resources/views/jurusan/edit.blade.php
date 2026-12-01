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
            @method('put')

            <div>
                <label>Kode Jurusan</label>
                <input type="text" name="kode" value="{{ old('kode', $jurusan->kode) }}">

                @error('kode')
                    <p>{{ 'message' }}</p>
                @enderror
            </div>
            <div>
                <label>Nama Jurusan</label>
                <input type="text" name="nama" value="{{ old('nama', $jurusan->nama) }}">

                @error('nama')
                    <p>{{ 'message' }}</p>
                @enderror
            </div>
            <div>
                <label>Jenjang</label>
                <select name="jenjang">
                    <option value="">--Pilih Jenjang--</option>
                    <option value="S1">S1</option>
                    <option value="S2">S2</option>
                    <option value="S3">S3</option>
                </select>
            </div>
            <div>
                <label>Akreditasi</label>
                <select name="akreditasi">
                    <option value="">--Akreditasi--</option>
                    <option value="Akreditasi">Akreditasi</option>
                    <option value="Unggul">Unggul</option>
                </select>
            </div>
            <div>
                <label>Keterangan</label>
                <textarea name="keterangan">{{ old('keterangan', $jurusan->keterangan) }}</textarea>
            </div>

            <button type="submit">Simpan Perubahan</button>
            <a href="{{ route('jurusan.index') }}">Batal</a>
        </form>
    </body>
</html>