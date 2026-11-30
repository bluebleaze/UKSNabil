<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Obat</title>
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

    @if (session('success'))
        <div style="color: green; padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; margin-bottom: 10px;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('obat.update', $obat->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div style="margin-bottom: 15px;">
            <label for="nama_obat" style="display: block; margin-bottom: 5px; font-weight: bold;">Nama Obat</label>
            <input type="text" name="nama_obat" id="nama_obat" value="{{ $obat->nama_obat }}" required style="width: 100%; padding: 8px;">
            @error('nama_obat')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>
        <div style="margin-bottom: 15px;">
            <label for="kategori" style="display: block; margin-bottom: 5px; font-weight: bold;">Kategori:</label>
            <select name="kategori" id="kategori" required style="width: 100%; padding: 8px;">
                <option value="Obat Demam" {{ $obat->kategori == 'Obat Demam' ? 'selected' : '' }}>Obat Demam</option>
                <option value="Obat Maag" {{ $obat->kategori == 'Obat Maag' ? 'selected' : '' }}>Obat Maag</option>
                <option value="Perlengkapan p3k" {{ $obat->kategori == 'Perlengkapan p3k' ? 'selected' : '' }}>Perlengkapan P3k</option>
            </select>
            @error('kategori')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>
        <div style="margin-bottom: 15px;">
            <label for="jumlah_stok" style="display: block; margin-bottom: 5px; font-weight: bold;">Jumlah Stok</label>
            <input type="number" name="jumlah_stok" id="jumlah_stok" value="{{ $obat->jumlah_stok }}" required min="0" style="width: 100%; padding: 8px;">
            @error('jumlah_stok')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>
        <div style="margin-bottom: 15px;">
            <label for="satuan" style="display: block; margin-bottom: 5px; font-weight: bold;">Satuan</label>
            <select name="satuan" id="satuan" required style="width: 100%; padding: 8px;">
                <option value="tablet" {{ $obat->satuan == 'tablet' ? 'selected' : '' }}>tablet</option>
                <option value="pcs" {{ $obat->satuan == 'pcs' ? 'selected' : '' }}>pcs</option>
                <option value="botol" {{ $obat->satuan == 'botol' ? 'selected' : '' }}>botol</option>
            </select>
            @error('satuan')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>
        <div style="margin-bottom: 15px;">
            <label for="tanggal_kadaluarsa" style="display: block; margin-bottom: 5px; font-weight: bold;">Tanggal Kadaluarsa</label>
            <input type="date" name="tanggal_kadaluarsa" id="tanggal_kadaluarsa" value="{{ $obat->tanggal_kadaluarsa }}" required style="width: 100%; padding: 8px;">
            @error('tanggal_kadaluarsa')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit" style="padding: 10px 20px; background: #28a745; color: white; border: none; cursor: pointer;">Update Obat</button>
        <a href="{{ route('obat.index') }}" style="margin-left: 10px; padding: 10px 20px; background: #6c757d; color: white; text-decoration: none;">Batal</a>
    </form>
</body>
</html>