<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Obat</title>
</head>
<body>
    @if (session('success'))
        <div style="color: green; padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; margin-bottom: 10px;">
            {{ session('success') }}
        </div>
    @endif

    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <td>Nama Obat</td>
                <td>Aturan Pakai</td>
                <td>Jumlah Stok</td>
                <td>Satuan</td>
                <td>Tanggal Kadaluarsa</td>
                <td>Keterangan</td>
                <td>Action</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($obats as $obat)
                <tr>
                    <td>{{ $obat->nama_obat }}</td>
                    <td>{{ $obat->aturan_pakai }}</td>
                    <td>{{ $obat->jumlah_stok }}</td>
                    <td>{{ $obat->satuan }}</td>
                    <td>{{ $obat->tanggal_kadaluarsa }}</td>
                    <td>{{ $obat->keterangan }}</td>
                    <td>
                        <a href="{{ route('obat.edit', $obat->id) }}">Edit</a> |
                        <form action="{{ route('obat.destroy', $obat->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <br>
    <a href="{{ route('obat.create') }}">Create Obat</a> |
    <a href="{{ route('kunjungan.index') }}">Create Kunjungan</a> |
    <a href="{{ route('siswa.index') }}">Create Siswa</a>
</body>
</html>