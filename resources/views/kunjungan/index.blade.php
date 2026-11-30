<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kunjungan</title>
    @include('partials.theme')
</head>
<body>
    <div class="container">
        <div class="card-header">
            <h1 class="card-title">Data Kunjungan</h1>
            <a href="{{ route('kunjungan.create') }}" class="btn btn-primary">Tambah Kunjungan</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>Nama Obat</th>
                            <th>Tanggal</th>
                            <th>Jml</th>
                            <th>Keluhan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kunjungans as $index => $kunjungan)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $kunjungan->siswa->nama }}</td>
                                <td>{{ $kunjungan->siswa->kelas }}</td>
                                <td><span class="badge badge-primary">{{ $kunjungan->siswa->jurusan }}</span></td>
                                <td>{{ $kunjungan->obat->nama_obat }}</td>
                                <td>{{ $kunjungan->tanggal_kunjungan }}</td>
                                <td>{{ $kunjungan->jumlah_obat }}</td>
                                <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $kunjungan->keluhan }}</td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('kunjungan.edit', $kunjungan->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                                        <form action="{{ route('kunjungan.destroy', $kunjungan->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="actions" style="margin-top: 16px;">
            <a href="{{ route('pdf.generate', ['type' => 'kunjungan']) }}" class="btn btn-primary" target="_blank">Export PDF</a>
            <a href="{{ route('kunjungan.excel') }}" class="btn btn-accent">Export Excel</a>
            <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Ke Siswa</a>
            <a href="{{ route('obat.index') }}" class="btn btn-secondary">Ke Obat</a>
        </div>
    </div>
</body>
</html>