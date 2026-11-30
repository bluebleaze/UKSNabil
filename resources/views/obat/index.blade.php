<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Obat</title>
    @include('partials.theme')
</head>
<body>
    <div class="container">
        <div class="card-header">
            <h1 class="card-title">Data Obat</h1>
            <a href="{{ route('obat.create') }}" class="btn btn-primary">Tambah Obat</a>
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
                            <th>Nama Obat</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Satuan</th>
                            <th>Kadaluarsa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($obats as $index => $obat)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $obat->nama_obat }}</td>
                                <td><span class="badge badge-accent">{{ $obat->kategori }}</span></td>
                                <td>{{ $obat->jumlah_stok }}</td>
                                <td>{{ $obat->satuan }}</td>
                                <td>{{ $obat->tanggal_kadaluarsa }}</td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('obat.edit', $obat->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                                        <form action="{{ route('obat.destroy', $obat->id) }}" method="POST" style="display: inline;">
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
            <a href="{{ route('pdf.generate', ['type' => 'obat']) }}" class="btn btn-primary" target="_blank">Export PDF</a>
            <a href="{{ route('obat.excel') }}" class="btn btn-accent">Export Excel</a>
            <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Ke Siswa</a>
            <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Ke Kunjungan</a>
        </div>
    </div>
</body>
</html>