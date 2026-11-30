<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table>
        <tbody>
            <a href="{{ route('obat.create') }}">Create Obat</a>
            <a href="{{ route('kunjungan.index') }}">Create Kunjungan</a>
            <a href="{{ route('siswa.index') }}">Create Siswa</a>
            <tr>
                <td>Nama Obat</td>
                <td>Aturan Pakai</td>
                <td>Keterangan</td>
                <td>Action</td>
            </tr>
            @foreach ($obats as $obat)
                <tr>
                    <td>{{ $obat->nama_obat }}</td>
                    <td>{{ $obat->aturan_pakai }}</td>
                    <td>{{ $obat->keterangan }}</td>
                    <td>
                        <a href="{{ route('obat.show', $obat->id) }}">View</a>
                        <a href="{{ route('obat.edit', $obat->id) }}">Edit</a>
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
</body>
</html>