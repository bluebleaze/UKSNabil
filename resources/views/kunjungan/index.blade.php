<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kunjungan</title>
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
                <td>Nama Siswa</td>
                <td>Kelas</td>
                <td>Jurusan</td>
                <td>Nama Obat</td>
                <td>Tanggal Kunjungan</td>
                <td>Jumlah Obat</td>
                <td>Keluhan</td>
                <td>Action</td>
            </tr>
        </thead>
        <tbody>
            @foreach($kunjungans as $kunjungan)
                <tr>
                    <td>{{ $kunjungan->siswa->nama }}</td>
                    <td>{{ $kunjungan->siswa->kelas }}</td>
                    <td>{{ $kunjungan->siswa->jurusan }}</td>
                    <td>{{ $kunjungan->obat->nama_obat }}</td>
                    <td>{{ $kunjungan->tanggal_kunjungan }}</td>
                    <td>{{ $kunjungan->jumlah_obat }}</td>
                    <td>{{ $kunjungan->keluhan }}</td>
                    <td>
                        <a href="{{ route('kunjungan.edit', $kunjungan->id) }}">Edit</a> |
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
    <br>
    <a href="{{ route('kunjungan.create') }}">Create Kunjungan</a> |
    <a href="{{ route('obat.index') }}">Create Obat</a> |
    <a href="{{ route('siswa.index') }}">Create Siswa</a> |
    <a href="{{ route('pdf.generate', ['type' => 'kunjungan']) }}" target="_blank">Export PDF Kunjungan</a> |
    <a href="{{ route('kunjungan.excel') }}">Export Excel Kunjungan</a>
</body>
</html>