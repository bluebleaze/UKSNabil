<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Obat</title>
    @include('partials.theme')
</head>
<body>
    <div class="container">
        <div class="card-header">
            <h1 class="card-title">Tambah Obat</h1>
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

        <div class="card">
            <form action="{{ route('obat.store') }}" method="POST">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Obat</label>
                        <input type="text" name="nama_obat" value="{{ old('nama_obat') }}" required placeholder="Nama obat">
                        @error('nama_obat') <span class="error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Obat Demam" {{ old('kategori') == 'Obat Demam' ? 'selected' : '' }}>Obat Demam</option>
                            <option value="Obat Maag" {{ old('kategori') == 'Obat Maag' ? 'selected' : '' }}>Obat Maag</option>
                            <option value="Perlengkapan P3k" {{ old('kategori') == 'Perlengkapan P3k' ? 'selected' : '' }}>Perlengkapan P3k</option>
                        </select>
                        @error('kategori') <span class="error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Jumlah Stok</label>
                        <input type="number" name="jumlah_stok" value="{{ old('jumlah_stok') }}" required min="0" placeholder="0">
                        @error('jumlah_stok') <span class="error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Satuan</label>
                        <select name="satuan" required>
                            <option value="">Pilih Satuan</option>
                            <option value="tablet" {{ old('satuan') == 'tablet' ? 'selected' : '' }}>tablet</option>
                            <option value="pcs" {{ old('satuan') == 'pcs' ? 'selected' : '' }}>pcs</option>
                            <option value="botol" {{ old('satuan') == 'botol' ? 'selected' : '' }}>botol</option>
                        </select>
                        @error('satuan') <span class="error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label>Tanggal Kadaluarsa</label>
                    <input type="date" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa') }}" required>
                    @error('tanggal_kadaluarsa') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="actions" style="margin-top: 24px;">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('obat.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>