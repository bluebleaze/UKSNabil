<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Kunjungan</title>
</head>
<body>
    @if ($errors->any())
        <div style="color: red; padding: 10px; background: #f8d7da; border: 1px solid #f5c6cb; margin-bottom: 10px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kunjungan.store') }}" method="POST">
        @csrf
        <div style="margin-bottom: 15px;">
            <label for="siswa_id" style="display: block; margin-bottom: 5px; font-weight: bold;">Nama Siswa:</label>
            <select name="siswa_id" id="siswa_id" required style="width: 100%; padding: 8px;">
                <option value="">-- Pilih Siswa --</option>
                @foreach($siswas as $siswa)
                    <option value="{{ $siswa->id }}">
                        {{ $siswa->nama }} ({{ $siswa->kelas }}) ({{ $siswa->jurusan }})
                    </option>
                @endforeach
            </select>
            @error('siswa_id')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label for="obat_id" style="display: block; margin-bottom: 5px; font-weight: bold;">Obat yang Diberikan:</label>
            <select name="obat_id" id="obat_id" required style="width: 100%; padding: 8px;">
                <option value="">-- Pilih Obat --</option>
                @foreach($obats as $obat)
                    <option value="{{ $obat->id }}">
                        {{ $obat->nama_obat }} (Stok: {{ $obat->jumlah_stok }})
                    </option>
                @endforeach
            </select>
            @error('obat_id')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label for="tanggal_kunjungan" style="display: block; margin-bottom: 5px; font-weight: bold;">Tanggal Kunjungan:</label>
            <input type="date" name="tanggal_kunjungan" id="tanggal_kunjungan" value="{{ now()->format('Y-m-d') }}" required style="width: 100%; padding: 8px;">
            @error('tanggal_kunjungan')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label for="jumlah_obat" style="display: block; margin-bottom: 5px; font-weight: bold;">Jumlah Obat:</label>
            <input type="number" name="jumlah_obat" id="jumlah_obat" min="1" value="1" required style="width: 100%; padding: 8px;">
            @error('jumlah_obat')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label for="keluhan" style="display: block; margin-bottom: 5px; font-weight: bold;">Keluhan:</label>
            <textarea name="keluhan" id="keluhan" required rows="4" style="width: 100%; padding: 8px;"></textarea>
            @error('keluhan')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit" style="padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer;">Create Kunjungan</button>
        <a href="{{ route('kunjungan.index') }}" style="margin-left: 10px; padding: 10px 20px; background: #6c757d; color: white; text-decoration: none;">Batal</a>
    </form>
</body>
</html>