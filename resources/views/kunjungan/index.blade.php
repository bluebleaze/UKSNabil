<x-layouts.custom title="Data Kunjungan">
    <div class="card-header">
        <h1 class="card-title">Data Kunjungan</h1>
        @can('manage-data')
            <a href="{{ route('kunjungan.create') }}" class="btn btn-primary">Tambah Kunjungan</a>
        @endcan
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" class="form-row" style="gap: 12px; align-items: end; margin-bottom: 20px;">
        <div class="form-group" style="flex: 1;">
            <label>Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama Siswa, Keluhan, Nama Obat..." class="form-input">
        </div>

        <div class="form-group">
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-input">
        </div>

        <div class="form-group">
            <label>Siswa</label>
            <select name="siswa_id" class="form-input">
                <option value="">Semua Siswa</option>
                @foreach(\App\Models\Siswa::all() as $siswa)
                    <option value="{{ $siswa->id }}" {{ request('siswa_id') == $siswa->id ? 'selected' : '' }}>
                        {{ $siswa->nama }} ({{ $siswa->kelas }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Obat</label>
            <select name="obat_id" class="form-input">
                <option value="">Semua Obat</option>
                @foreach(\App\Models\Obat::all() as $obat)
                    <option value="{{ $obat->id }}" {{ request('obat_id') == $obat->id ? 'selected' : '' }}>
                        {{ $obat->nama_obat }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group" style="margin-bottom: 0;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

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
                        @can('manage-data')
                            <th>Aksi</th>
                        @endcan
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
                            @can('manage-data')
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
                            @endcan
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div style="margin-top: 16px;">
        {{ $kunjungans->links() }}
    </div>

    <div class="actions" style="margin-top: 16px;">
        <a href="{{ route('pdf.generate', ['type' => 'kunjungan']) }}" class="btn btn-primary" target="_blank">Export PDF</a>
        <a href="{{ route('kunjungan.excel') }}" class="btn btn-accent">Export Excel</a>
        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Ke Siswa</a>
        <a href="{{ route('obat.index') }}" class="btn btn-secondary">Ke Obat</a>
    </div>
</x-layouts.custom>