<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa</title>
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

    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div style="margin-bottom: 15px;">
            <label for="nama" style="display: block; margin-bottom: 5px; font-weight: bold;">Nama:</label>
            <input type="text" name="nama" id="nama" value="{{ $siswa->nama }}" required style="width: 100%; padding: 8px;">
            @error('nama')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>
        <div style="margin-bottom: 15px;">
            <label for="kelas" style="display: block; margin-bottom: 5px; font-weight: bold;">Kelas:</label>
            <input type="text" name="kelas" id="kelas" value="{{ $siswa->kelas }}" required style="width: 100%; padding: 8px;">
            @error('kelas')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>
        <div style="margin-bottom: 15px;">
            <label for="jurusan" style="display: block; margin-bottom: 5px; font-weight: bold;">Jurusan:</label>
            <select name="jurusan" id="jurusan" required style="width: 100%; padding: 8px;">
                <option value="PPLG" {{ $siswa->jurusan == 'PPLG' ? 'selected' : '' }}>PPLG</option>
                <option value="TJKT" {{ $siswa->jurusan == 'TJKT' ? 'selected' : '' }}>TJKT</option>
                <option value="DKV" {{ $siswa->jurusan == 'DKV' ? 'selected' : '' }}>DKV</option>
                <option value="ANIMASI" {{ $siswa->jurusan == 'ANIMASI' ? 'selected' : '' }}>ANIMASI</option>
            </select>
            @error('jurusan')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>
        <div style="margin-bottom: 15px;">
            <label for="jenis_kelamin" style="display: block; margin-bottom: 5px; font-weight: bold;">Jenis Kelamin:</label>
            <select name="jenis_kelamin" id="jenis_kelamin" required style="width: 100%; padding: 8px;">
                <option value="Laki-laki" {{ $siswa->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ $siswa->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
            @error('jenis_kelamin')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>
        <div style="margin-bottom: 15px;">
            <label for="no_hp" style="display: block; margin-bottom: 5px; font-weight: bold;">Nomor HP:</label>
            <input type="text" name="no_hp" id="no_hp" value="{{ $siswa->no_hp }}" required style="width: 100%; padding: 8px;">
            @error('no_hp')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit" style="padding: 10px 20px; background: #28a745; color: white; border: none; cursor: pointer;">Update Siswa</button>
        <a href="{{ route('siswa.index') }}" style="margin-left: 10px; padding: 10px 20px; background: #6c757d; color: white; text-decoration: none;">Batal</a>
    </form>
</body>
</html>