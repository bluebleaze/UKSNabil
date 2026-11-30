<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1">
        <thead>
            <tr>
                <td>Nama Obat</td>
                <td>Aturan Pakai</td>
                <td>Keterangan</td>
                <td>Action</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($kunjungans as $kunjungan)
                <tr>
                    <td>{{ $kunjungan->nama_obat }}</td>
                    <td>{{ $kunjungan->aturan_pakai }}</td>
                    <td>{{ $kunjungan->keterangan }}</td>
                    <td>
                        <a href="{{ route('obat.show', $kunjungan->id) }}">View</a>
                        <a href="{{ route('obat.edit', $kunjungan->id) }}">Edit</a>
                        <form action="{{ route('obat.destroy', $kunjungan->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            
            @endforeach
        </tbody>
    </table>
</body>
</html>