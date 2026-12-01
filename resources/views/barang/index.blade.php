<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Tabel Barang</title>
    </head>
    <body>
        <h1>Daftar Mata Kuliah</h1>

        @if(session('success'))
            <p style="color:green">{{ session('success') }}</p>
        @endif

        <a href="{{route('barang.create') }}">Tambah Barang</a>

        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Kategori Barang</th>
                    <th>status</th>
                    <th>Dibuat</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($barangs as $b)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $b->kode_barang }}</td>
                        <td>{{ $b->nama_barang }}</td>
                        <td>{{ $b->kategori_barang }}</td>
                        <td>
                            @if ($b->status == 'Aktif')
                                <span style="color: green">{{ $b->status }}</span>
                            @else
                                <span style="color: red">{{ $b->status }}</span>
                            @endif
                        </td>
                        <td>{{ $b->created_at->format('d-m-Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </body>
</html>