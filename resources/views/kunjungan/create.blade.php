<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Kunjungan</title>
</head>
<body>
    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kunjungan.store') }}" method="POST">
        @csrf
        <div>
            <label for="siswa_id">Nama Siswa:</label>
            <select name="siswa_id" id="siswa_id" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach($siswas as $siswa)
                    <option value="{{ $siswa->id }}">
                        {{ $siswa->nama }} ({{ $siswa->kelas }}) ({{ $siswa->jurusan }})
                    </option>
                @endforeach
            </select>
            @error('siswa_id')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="obat_id">Obat yang Diberikan:</label>
            <select name="obat_id" id="obat_id" required>
                <option value="">-- Pilih Obat --</option>
                @foreach($obats as $obat)
                    <option value="{{ $obat->id }}">
                        {{ $obat->nama_obat }} (Stok: {{ $obat->jumlah_stok }})
                    </option>
                @endforeach
            </select>
            @error('obat_id')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="tanggal_kunjungan">Tanggal Kunjungan:</label>
            <input type="date" name="tanggal_kunjungan" id="tanggal_kunjungan" value="{{ now()->format('Y-m-d') }}" required>
            @error('tanggal_kunjungan')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="jumlah_obat">Jumlah Obat:</label>
            <input type="number" name="jumlah_obat" id="jumlah_obat" min="1" value="1" required>
            @error('jumlah_obat')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="keluhan">Keluhan:</label>
            <textarea name="keluhan" id="keluhan" required></textarea>
            @error('keluhan')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit">Create Kunjungan</button>
        <a href="{{ route('kunjungan.index') }}">Batal</a>
    </form>
</body>
</html>