<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kunjungan</title>
    @include('partials.theme')
</head>
<body>
    <div class="container">
        <div class="card-header">
            <h1 class="card-title">Tambah Kunjungan</h1>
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
            <form action="{{ route('kunjungan.store') }}" method="POST">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Siswa</label>
                        <select name="siswa_id" required>
                            <option value="">Pilih Siswa</option>
                            @foreach($siswas as $siswa)
                                <option value="{{ $siswa->id }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                    {{ $siswa->nama }} ({{ $siswa->kelas }}) - {{ $siswa->jurusan }}
                                </option>
                            @endforeach
                        </select>
                        @error('siswa_id') <span class="error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Obat yang Diberikan</label>
                        <select name="obat_id" required>
                            <option value="">Pilih Obat</option>
                            @foreach($obats as $obat)
                                <option value="{{ $obat->id }}" {{ old('obat_id') == $obat->id ? 'selected' : '' }}>
                                    {{ $obat->nama_obat }} (Stok: {{ $obat->jumlah_stok }})
                                </option>
                            @endforeach
                        </select>
                        @error('obat_id') <span class="error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal Kunjungan</label>
                        <input type="date" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', now()->format('Y-m-d')) }}" required>
                        @error('tanggal_kunjungan') <span class="error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Jumlah Obat</label>
                        <input type="number" name="jumlah_obat" value="{{ old('jumlah_obat', 1) }}" required min="1" placeholder="1">
                        @error('jumlah_obat') <span class="error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label>Keluhan</label>
                    <textarea name="keluhan" rows="4" required placeholder="Keluhan siswa...">{{ old('keluhan') }}</textarea>
                    @error('keluhan') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="actions" style="margin-top: 24px;">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>