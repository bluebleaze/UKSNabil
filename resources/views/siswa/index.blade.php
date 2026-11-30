<x-layouts.custom title="Data Siswa">
    <div class="card-header">
        <h1 class="card-title">Data Siswa</h1>
        @can('manage-data')
            <a href="{{ route('siswa.create') }}" class="btn btn-primary">Tambah Siswa</a>
        @endcan
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Filter & Search Form -->
    <form method="GET" class="form-row" style="gap: 12px; align-items: end; margin-bottom: 20px;">
        <div class="form-group" style="flex: 1;">
            <label>Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama, Kelas, Jurusan, HP..." class="form-input">
        </div>

        <div class="form-group">
            <label>Jurusan</label>
            <select name="jurusan" class="form-input">
                <option value="">Semua Jurusan</option>
                <option value="PPLG" {{ request('jurusan') == 'PPLG' ? 'selected' : '' }}>PPLG</option>
                <option value="TJKT" {{ request('jurusan') == 'TJKT' ? 'selected' : '' }}>TJKT</option>
                <option value="DKV" {{ request('jurusan') == 'DKV' ? 'selected' : '' }}>DKV</option>
                <option value="ANIMASI" {{ request('jurusan') == 'ANIMASI' ? 'selected' : '' }}>ANIMASI</option>
            </select>
        </div>

        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-input">
                <option value="">Semua</option>
                <option value="Laki-laki" {{ request('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ request('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>

        <div class="form-group">
            <label>Kelas</label>
            <input type="text" name="kelas" value="{{ request('kelas') }}" placeholder="Contoh: 11R1" class="form-input">
        </div>

        <div class="form-group" style="margin-bottom: 0;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Reset</a>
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
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Jenis Kelamin</th>
                        <th>Nomor HP</th>
                        @can('manage-data')
                            <th>Aksi</th>
                        @endcan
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
                            @can('manage-data')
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
                            @endcan
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div style="margin-top: 16px;">
        {{ $siswas->links() }}
    </div>

    <div class="actions" style="margin-top: 16px;">
        <a href="{{ route('pdf.generate', ['type' => 'siswa']) }}" class="btn btn-primary" target="_blank">Export PDF</a>
        <a href="{{ route('siswa.excel') }}" class="btn btn-accent">Export Excel</a>
        <a href="{{ route('obat.index') }}" class="btn btn-secondary">Ke Obat</a>
        <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Ke Kunjungan</a>
    </div>
</x-layouts.custom>