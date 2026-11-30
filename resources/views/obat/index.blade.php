<x-layouts.custom title="Data Obat">
    <div class="card-header">
        <h1 class="card-title">Data Obat</h1>
        @can('manage-data')
            <a href="{{ route('obat.create') }}" class="btn btn-primary">Tambah Obat</a>
        @endcan
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error_popup'))
        <script>
            alert(@json(session('error_popup')));
        </script>
    @endif

    <form method="GET" class="form-row" style="gap: 12px; align-items: end; margin-bottom: 20px;">
        <div class="form-group" style="flex: 1;">
            <label>Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama Obat, Kategori, Satuan..." class="form-input">
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" class="form-input">
                <option value="">Semua Kategori</option>
                <option value="Obat Demam" {{ request('kategori') == 'Obat Demam' ? 'selected' : '' }}>Obat Demam</option>
                <option value="Obat Maag" {{ request('kategori') == 'Obat Maag' ? 'selected' : '' }}>Obat Maag</option>
                <option value="Perlengkapan P3k" {{ request('kategori') == 'Perlengkapan P3k' ? 'selected' : '' }}>Perlengkapan P3k</option>
            </select>
        </div>

        <div class="form-group">
            <label>Satuan</label>
            <select name="satuan" class="form-input">
                <option value="">Semua Satuan</option>
                <option value="tablet" {{ request('satuan') == 'tablet' ? 'selected' : '' }}>tablet</option>
                <option value="pcs" {{ request('satuan') == 'pcs' ? 'selected' : '' }}>pcs</option>
                <option value="botol" {{ request('satuan') == 'botol' ? 'selected' : '' }}>botol</option>
            </select>
        </div>

        <div class="form-group" style="margin-bottom: 0;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('obat.index') }}" class="btn btn-secondary">Reset</a>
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
                        <th>Foto</th>
                        <th>Nama Obat</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Kadaluarsa</th>
                        <th>Status</th>
                        @can('manage-data')
                            <th>Aksi</th>
                        @endcan
                    </tr>
                </thead>
                <tbody>
                    @foreach ($obats as $index => $obat)
                        @php
                            $kunjunganCount = $obat->kunjungans_count ?? $obat->kunjungans()->count();
                            $hasKunjungan = $kunjunganCount > 0;
                        @endphp
                        <tr {{ $hasKunjungan ? 'style="background-color: #fff8e1;"' : '' }}>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if ($obat->gambar)
                                    <img src="{{ asset('storage/' . $obat->gambar) }}" alt="{{ $obat->nama_obat }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $obat->nama_obat }}</td>
                            <td><span class="badge badge-accent">{{ $obat->kategori }}</span></td>
                            <td>{{ $obat->jumlah_stok }}</td>
                            <td>{{ $obat->satuan }}</td>
                            <td>{{ $obat->tanggal_kadaluarsa }}</td>
                            <td>
                                @if ($hasKunjungan)
                                    <span class="badge" style="background: #ffc107; color: #000; font-weight: 600;">
                                        ⚠ Sedang Digunakan ({{ $kunjunganCount }} kunjungan)
                                    </span>
                                @else
                                    <span class="badge badge-success">Tersedia</span>
                                @endif
                            </td>
                            @can('manage-data')
                                <td>
                                    <div class="actions">
                                        @if (!$hasKunjungan)
                                            <a href="{{ route('obat.edit', $obat->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                                        @else
                                            <button type="button" class="btn btn-secondary btn-sm" disabled style="opacity: 0.5; cursor: not-allowed;" onclick="alert('Tidak bisa, obat sedang digunakan pengunjung')">Edit</button>
                                        @endif
                                        <form action="{{ route('obat.destroy', $obat->id) }}" method="POST" data-obat-delete data-obat-used="{{ $hasKunjungan ? 'true' : 'false' }}" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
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
        {{ $obats->links() }}
    </div>

    <div class="actions" style="margin-top: 16px;">
        <a href="{{ route('pdf.generate', ['type' => 'obat']) }}" class="btn btn-primary" target="_blank">Export PDF</a>
        <a href="{{ route('obat.excel') }}" class="btn btn-accent">Export Excel</a>
        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Ke Siswa</a>
        <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Ke Kunjungan</a>
    </div>

    <script>
        document.querySelectorAll('[data-obat-delete]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (form.dataset.obatUsed === 'true') {
                    event.preventDefault();
                    alert('Obat tidak dapat dihapus karena sedang digunakan dalam data kunjungan.');
                    return;
                }

                if (!confirm('Yakin ingin menghapus obat ini?')) {
                    event.preventDefault();
                }
            });
        });
    </script>
</x-layouts.custom>