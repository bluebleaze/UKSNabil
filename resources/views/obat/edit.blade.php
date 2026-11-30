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

    <div class="card">
        <form action="{{ route('obat.update', $obat->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="form-group">
                    <label>Nama Obat</label>
                    <input type="text" name="nama_obat" value="{{ $obat->nama_obat }}" required placeholder="Nama obat" class="form-input">
                    @error('nama_obat') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori" required class="form-input">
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
                    <input type="number" name="jumlah_stok" value="{{ $obat->jumlah_stok }}" required min="0" class="form-input">
                    @error('jumlah_stok') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Satuan</label>
                    <select name="satuan" required class="form-input">
                        <option value="tablet" {{ $obat->satuan == 'tablet' ? 'selected' : '' }}>tablet</option>
                        <option value="pcs" {{ $obat->satuan == 'pcs' ? 'selected' : '' }}>pcs</option>
                        <option value="botol" {{ $obat->satuan == 'botol' ? 'selected' : '' }}>botol</option>
                    </select>
                    @error('satuan') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Tanggal Kadaluarsa</label>
                <input type="date" name="tanggal_kadaluarsa" value="{{ $obat->tanggal_kadaluarsa }}" required class="form-input">
                @error('tanggal_kadaluarsa') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Foto Obat (Opsional, JPG/PNG Maks 2MB)</label>
                @if ($obat->gambar)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $obat->gambar) }}" alt="Foto Obat" style="max-height: 100px;">
                    </div>
                @endif
                <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror">
                @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="actions" style="margin-top: 24px;">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('obat.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.custom>