<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Tambah Data Barang</title>
    </head>
    <body>
        <h1>Tambah Data Barang</h1>
        <form action="{{ route('barang.store') }}" method="POST">
            @csrf

            <div>
                <label>Kode Barang</label>
                <input type="text" name="kode_barang" value="{{ old('kode_barang') }}">

                @error('kode_barang')
                    <p style="color:red">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" value="{{ old('nama_barang') }}">

                @error('nama_barang')
                    <p style="color:red">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label>Kategori Barang</label>
                <select name="kategori_barang" required>
                    <option value="">--Kategori Barang--</option>
                    <option value="Elektronik">Elektronik</option>
                    <option value="Alat Tulis">Alat Tulis</option>
                    <option value="Perabot">Perabot</option>
                    <option value="Pakaian">Pakaian</option>
                    <option value="Lainnya">Lainnya</option>
                </select>

                @error('kategori_barang')
                    <p style="color:red">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label>Status : </label>
                <label><input type="radio" name="status" value="Aktif">Aktif</label>
                <label><input type="radio" name="status" value="Tidak Aktif">Tidak Aktif</label>

                @error('status')
                    <p style="color:red">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">Simpan</button>
            <a href="{{ route('barang.index') }}">Kembali</a>
        </form>
    </body>
</html>