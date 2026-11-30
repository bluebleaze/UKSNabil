<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Obat</title>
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

    @if (session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif

    <form action="{{ route('obat.update', $obat->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label for="nama_obat">Nama Obat</label>
            <input type="text" name="nama_obat" id="nama_obat" value="{{ $obat->nama_obat }}" required>
            @error('nama_obat')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>
            <label for="kategori">Kategori:</label>
            <select name="kategori" id="kategori" required>
                <option value="Obat Demam">Obat Demam</option>
                <option value="Obat Magg">Obat Maag</option>
                <option value="Perlengkapan p3k">Perlengkapan P3k</option>
            </select>
            @error('kategori')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>
        <div>
            <label for="jumlah_stok">Jumlah Stok</label>
            <input type="number" name="jumlah_stok" id="jumlah_stok" value="{{ $obat->jumlah_stok }}" required min="0">
            @error('jumlah_stok')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>
        <div>
            <label for="satuan">Satuan</label>
            <select name="satuan" id="satuan" value={{ old('kategori', $obat->kategori) }}required>
                <option value="tablet">tablet</option>
                <option value="pcs">pcs</option>
                <option value="botol">botol</option>
            </select>
            @error('satuan')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>
        <div>
            <label for="tanggal_kadaluarsa">Tanggal Kadaluarsa</label>
            <input type="date" name="tanggal_kadaluarsa" id="tanggal_kadaluarsa" value="{{ $obat->tanggal_kadaluarsa }}" required>
            @error('tanggal_kadaluarsa')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit">Update Obat</button>
        <a href="{{ route('obat.index') }}">Batal</a>
    </form>
</body>
</html>