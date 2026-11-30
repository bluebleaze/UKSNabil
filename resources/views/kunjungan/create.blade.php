<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('kunjungan.store') }}" method="POST">
        @csrf
        <div>
            <label for="siswa_id">Nama Siswa:</label>
            <select name="siswa_id" id="siswa_id" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach($siswas as $siswa)
                    <option value="{{ $siswa->id }}">
                        {{ $siswa->nis }} - {{ $siswa->nama }} ({{ $siswa->kelas }}) ({{ $siswa->jenis_kelamin }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="obat_id">Obat yang Diberikan:</label>
            <select name="obat_id" id="obat_id" required>
                <option value="">-- Pilih Obat --</option>
                @foreach($obats as $obat)
                    <option value="{{ $obat->id }}">
                        {{ $obat->nama_obat }} (Stok: {{ $obat->stok }})
                    </option>
                @endforeach
            </select>
            error('obat_id')
                <div class="text-danger">{{ $message }}</div>
            enderror
        </div>

        <div>
            <label for="keluhan">Keluhan:</label>
            <textarea name="keluhan" id="keluhan" required></textarea>
        </div>
        <button type="submit">Create Kunjungan</button>
    </form>
</body>
</html>