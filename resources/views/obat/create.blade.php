<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Obat</title>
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

    <form action="{{ route('obat.store') }}" method="POST">
        @csrf
        <div style="margin-bottom: 15px;">
            <label for="nama_obat" style="display: block; margin-bottom: 5px; font-weight: bold;">Nama Obat</label>
            <input type="text" name="nama_obat" id="nama_obat" required style="width: 100%; padding: 8px;">
            @error('nama_obat')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>
        <div style="margin-bottom: 15px;">
            <label for="kategori" style="display: block; margin-bottom: 5px; font-weight: bold;">Kategori:</label>
            <select name="kategori" id="kategori" required style="width: 100%; padding: 8px;">
                <option value="Obat Demam">Obat Demam</option>
                <option value="Obat Maag">Obat Maag</option>
                <option value="Perlengkapan p3k">Perlengkapan P3k</option>
            </select>
            @error('kategori')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>
        <div style="margin-bottom: 15px;">
            <label for="jumlah_stok" style="display: block; margin-bottom: 5px; font-weight: bold;">Jumlah Stok</label>
            <input type="number" name="jumlah_stok" id="jumlah_stok" required min="0" style="width: 100%; padding: 8px;">
            @error('jumlah_stok')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>
        <div style="margin-bottom: 15px;">
            <label for="satuan" style="display: block; margin-bottom: 5px; font-weight: bold;">Satuan</label>
            <select name="satuan" id="satuan" required style="width: 100%; padding: 8px;">
                <option value="tablet">tablet</option>
                <option value="pcs">pcs</option>
                <option value="botol">botol</option>
            </select>
            @error('satuan')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>
        <div style="margin-bottom: 15px;">
            <label for="tanggal_kadaluarsa" style="display: block; margin-bottom: 5px; font-weight: bold;">Tanggal Kadaluarsa</label>
            <input type="date" name="tanggal_kadaluarsa" id="tanggal_kadaluarsa" required style="width: 100%; padding: 8px;">
            @error('tanggal_kadaluarsa')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit" style="padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer;">Create Obat</button>
        <a href="{{ route('obat.index') }}" style="margin-left: 10px; padding: 10px 20px; background: #6c757d; color: white; text-decoration: none;">Batal</a>
    </form>
</body>
</html>