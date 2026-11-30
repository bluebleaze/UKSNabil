<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('obat.update', $obat->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label for="nama_obat">Nama Obat</label>
            <input type="text" name="nama_obat" id="nama_obat" value="{{ $obat->nama_obat }}" required>
        </div>
        <div>
            <label for="aturan_pakai">Aturan Pakai</label>
            <input type="text" name="aturan_pakai" id="aturan_pakai" value="{{ $obat->aturan_pakai }}" required>
        </div>
        <div>
            <label for="keterangan">Keterangan</label>
            <textarea name="keterangan" id="keterangan">{{ $obat->keterangan }}</textarea>
        </div>
        <button type="submit">Update Obat</button>
    </form>
</body>
</html>