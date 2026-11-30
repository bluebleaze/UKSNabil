<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
    @include('partials.theme')
</head>
<body>
    <div class="container">
        <div class="card-header">
            <h1 class="card-title">Data Siswa</h1>
            <a href="{{ route('siswa.create') }}" class="btn btn-primary">Tambah Siswa</a>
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
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>Jenis Kelamin</th>
                            <th>Nomor HP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($siswas as $index => $s)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $s->nama }}</td>
                                <td>{{ $s->kelas }}</td>
                                <td><span class="badge badge-primary">{{ $s->jurusan }}</span></td>
                                <td>{{ $s->jenis_kelamin }}</td>
                                <td>{{ $s->no_hp }}</td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('siswa.edit', $s->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                                        <form action="{{ route('siswa.destroy', $s->id) }}" method="POST" style="display: inline;">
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
            <a href="{{ route('pdf.generate', ['type' => 'siswa']) }}" class="btn btn-primary" target="_blank">Export PDF</a>
            <a href="{{ route('siswa.excel') }}" class="btn btn-accent">Export Excel</a>
            <a href="{{ route('obat.index') }}" class="btn btn-secondary">Ke Obat</a>
            <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Ke Kunjungan</a>
        </div>
    </div>
</body>
</html>