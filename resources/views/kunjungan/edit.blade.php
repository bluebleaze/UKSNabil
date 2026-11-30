<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('kunjungan.update', $kunjungan->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label for="siswa_id">Nama Siswa:</label>
            <select name="siswa_id" id="siswa_id" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach($siswas as $siswa)
                    <option value="{{ $siswa->id }}" {{ $kunjungan->siswa_id == $siswa->id ? 'selected' : '' }}>
                        {{ $siswa->nis }} - {{ $siswa->nama }} ({{ $siswa->kelas }}) ({{ $siswa->jenis_kelamin }})
                    </option>
                @endforeach
            
            </select>
            <select name="obat_id" id="obat_id" required>
                <option value="">-- Pilih Obat --</option>
                @foreach ($obats as $obat)
                    <option value="{{ $obat->id }}" {{ $kunjungan->obat_id == $obat->id ? 'selected' : '' }}>
                        {{ $obat->nama_obat }} (Stok: {{ $obat->stok }})
                    </option>
                
                @endforeach
            </select>
            <div>
                <label for="keluhan">Keluhan:</label>
                <textarea name="keluhan" id="keluhan" required>{{ $kunjungan->keluhan }}</textarea>
        </div>
        <button type="submit">Update</button>
    </form>
</body>
</html>