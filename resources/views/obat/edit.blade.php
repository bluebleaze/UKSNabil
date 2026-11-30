<x-layouts.custom title="Edit Obat">
    <div class="card-header">
        <h1 class="card-title">Edit Obat</h1>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @php
        $hasKunjungan = ($kunjunganCount ?? $obat->kunjungans()->count()) > 0;
    @endphp

    @if ($hasKunjungan)
        <div class="alert alert-warning" style="background: #fff3cd; border: 1px solid #ffc107; color: #856404; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
            <strong>⚠️ Peringatan:</strong> Obat ini sudah digunakan dalam <strong>{{ $kunjunganCount ?? $obat->kunjungans()->count() }}</strong> kunjungan.
            <br>Data obat tidak dapat diubah karena sudah memiliki riwayat penggunaan.
        </div>
    @endif

    <div class="card">
        <form action="{{ route('obat.update', $obat->id) }}" method="POST" enctype="multipart/form-data" id="obatEditForm">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="form-group">
                    <label>Nama Obat</label>
                    <input type="text" name="nama_obat" value="{{ $obat->nama_obat }}" required placeholder="Nama obat" class="form-input" {{ $hasKunjungan ? 'readonly' : '' }}>
                    @error('nama_obat') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori" required class="form-input" {{ $hasKunjungan ? 'disabled' : '' }}>
                        <option value="Obat Demam" {{ $obat->kategori == 'Obat Demam' ? 'selected' : '' }}>Obat Demam</option>
                        <option value="Obat Maag" {{ $obat->kategori == 'Obat Maag' ? 'selected' : '' }}>Obat Maag</option>
                        <option value="Perlengkapan P3k" {{ $obat->kategori == 'Perlengkapan P3k' ? 'selected' : '' }}>Perlengkapan P3k</option>
                    </select>
                    @error('kategori') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Jumlah Stok</label>
                    <input type="number" name="jumlah_stok" value="{{ $obat->jumlah_stok }}" required min="0" class="form-input" {{ $hasKunjungan ? 'readonly' : '' }}>
                    @error('jumlah_stok') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Satuan</label>
                    <select name="satuan" required class="form-input" {{ $hasKunjungan ? 'disabled' : '' }}>
                        <option value="tablet" {{ $obat->satuan == 'tablet' ? 'selected' : '' }}>tablet</option>
                        <option value="pcs" {{ $obat->satuan == 'pcs' ? 'selected' : '' }}>pcs</option>
                        <option value="botol" {{ $obat->satuan == 'botol' ? 'selected' : '' }}>botol</option>
                    </select>
                    @error('satuan') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Tanggal Kadaluarsa</label>
                <input type="date" name="tanggal_kadaluarsa" value="{{ $obat->tanggal_kadaluarsa }}" required class="form-input" {{ $hasKunjungan ? 'readonly' : '' }}>
                @error('tanggal_kadaluarsa') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Foto Obat (Opsional, JPG/PNG Maks 2MB)</label>
                @if ($obat->gambar)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $obat->gambar) }}" alt="Foto Obat" style="max-height: 100px;">
                    </div>
                @endif
                <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" {{ $hasKunjungan ? 'disabled' : '' }}>
                @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="actions" style="margin-top: 24px;">
                @if (!$hasKunjungan)
                    <button type="submit" class="btn btn-primary">Update</button>
                @else
                    <button type="button" class="btn btn-primary" disabled style="opacity: 0.6; cursor: not-allowed;">Update (Tidak Diperbolehkan)</button>
                @endif
                <a href="{{ route('obat.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('obatEditForm');
            const hasKunjungan = {{ $hasKunjungan ? 'true' : 'false' }};

            if (hasKunjungan) {
                // Prevent form submission
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    alert('Tidak bisa, obat sedang digunakan pengunjung');
                    return false;
                });

                // Also prevent clicking the update button
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        alert('Tidak bisa, obat sedang digunakan pengunjung');
                        return false;
                    });
                }
            }
        });
    </script>
    @endpush
</x-layouts.custom>