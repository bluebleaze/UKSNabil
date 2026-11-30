<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kunjungan</title>
    @include('partials.theme')
</head>
<body>
    <div class="container">
        <div class="card-header">
            <h1 class="card-title">Edit Kunjungan</h1>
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
            <form action="{{ route('kunjungan.update', $kunjungan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Siswa</label>
                        <select name="siswa_id" required>
                            <option value="">Pilih Siswa</option>
                            @foreach($siswas as $siswa)
                                <option value="{{ $siswa->id }}" {{ $kunjungan->siswa_id == $siswa->id ? 'selected' : '' }}>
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
                                <option value="{{ $obat->id }}" {{ $kunjungan->obat_id == $obat->id ? 'selected' : '' }}>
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
                        <input type="date" name="tanggal_kunjungan" value="{{ $kunjungan->tanggal_kunjungan }}" required>
                        @error('tanggal_kunjungan') <span class="error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Jumlah Obat</label>
                        <input type="number" name="jumlah_obat" value="{{ $kunjungan->jumlah_obat }}" required min="1">
                        @error('jumlah_obat') <span class="error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label>Keluhan</label>
                    <textarea name="keluhan" rows="4" required>{{ $kunjungan->keluhan }}</textarea>
                    @error('keluhan') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="actions" style="margin-top: 24px;">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>