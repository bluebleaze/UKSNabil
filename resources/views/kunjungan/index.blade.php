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
            <a href="{{ route('kunjungan.create') }}">Create New Kunjungan</a>
            <a href="{{ route('obat.index') }}">Create New Obat</a>
            <a href="{{ route('siswa.index') }}">Create New Siswa</a>
            <tr>
                <td>Nama siswa</td>
                <td>Nama obat</td>
                <td>Keluhan</td>
                <td>Action</td>
            </tr>
            @foreach($kunjungans as $kunjungan)
                <tr>
                    <td>{{ $kunjungan->siswa->nama_siswa }}</td>
                    <td>{{ $kunjungan->obat->nama_obat }}</td>
                    <td>{{ $kunjungan->keluhan }}</td>
                    <td>
                        <a href="{{ route('kunjungan.show', $kunjungan->id) }}">View</a>
                        <a href="{{ route('kunjungan.edit', $kunjungan->id) }}">Edit</a>
                        <form action="{{ route('kunjungan.destroy', $kunjungan->id) }}" method="POST" style="display: inline;">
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