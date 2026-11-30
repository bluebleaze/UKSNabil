<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table</title>
</head>
<body>
    <table>
        <tr>
            <td>NIS</td>
            <td>Nama</td>
            <td>Kelas</td>
            <td>Jenis Kelamin</td>
            <td>Action</td>
        </tr>
        @foreach ($siswas as $s)
            <tr>
                <td>{{ $s->nis }}</td> 
                <td>{{ $s->nama }}</td>
                <td>{{ $s->kelas }}</td>
                <td>{{ $s->jenis_kelamin }}</td>
                <td>
                    <a href="{{ route('siswa.show', $s->id) }}">View</a>
                    <a href="{{ route('siswa.edit', $s->id) }}">Edit</a>
                    
                    <form action="{{ route('siswa.destroy', $s->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        <a href="{{ route('siswa.create') }}">Create Siswa</a>
        <a href="{{ route('obat.index') }}">Bikin Obat</a>
        <a href="{{ route('kunjungan.index') }}">Bikin Kunjungan</a>
    </table>
</body>
</html>