<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
</head>
<body>
    @if (session('success'))
        <div style="color: green; padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; margin-bottom: 10px;">
            {{ session('success') }}
        </div>
    @endif

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <td>Nama</td>
            <td>Kelas</td>
            <td>Jurusan</td>
            <td>Jenis Kelamin</td>
            <td>Nomor HP</td>
            <td>Action</td>
        </tr>
        @foreach ($siswas as $s)
            <tr>
                <td>{{ $s->nama }}</td>
                <td>{{ $s->kelas }}</td>
                <td>{{ $s->jurusan }}</td>
                <td>{{ $s->jenis_kelamin }}</td>
                <td>{{ $s->no_hp }}</td>
                <td>
                    <a href="{{ route('siswa.edit', $s->id) }}">Edit</a> |
                    <form action="{{ route('siswa.destroy', $s->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
    <br>
    <a href="{{ route('siswa.create') }}">Create Siswa</a> |
    <a href="{{ route('obat.index') }}">Bikin Obat</a> |
    <a href="{{ route('kunjungan.index') }}">Bikin Kunjungan</a> |
    <a href="{{ route('pdf.generate', ['type' => 'siswa']) }}" target="_blank">Export PDF Siswa</a>
    <a href="{{ route('siswa.excel') }}">Export Excel</a>
</body>
</html>