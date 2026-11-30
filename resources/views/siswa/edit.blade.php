<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa</title>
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

    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label for="nama">Nama:</label>
            <input type="text" name="nama" id="nama" value="{{ $siswa->nama }}" required>
            @error('nama')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>
        <div>
            <label for="kelas">Kelas:</label>
            <input type="text" name="kelas" id="kelas" value="{{ $siswa->kelas }}" required>
            @error('kelas')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>
        <div>
            <label for="jurusan">Jurusan:</label>
            <select name="jurusan" id="jurusan" required>
                <option value="PPLG" {{ $siswa->jurusan == 'PPLG' ? 'selected' : '' }}>PPLG</option>
                <option value="TJKT" {{ $siswa->jurusan == 'TJKT' ? 'selected' : '' }}>TJKT</option>
                <option value="DKV" {{ $siswa->jurusan == 'DKV' ? 'selected' : '' }}>DKV</option>
                <option value="ANIMASI" {{ $siswa->jurusan == 'ANIMASI' ? 'selected' : '' }}>ANIMASI</option>
            </select>
            @error('jurusan')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>
        <div>
            <label for="jenis_kelamin">Jenis Kelamin:</label>
            <select name="jenis_kelamin" id="jenis_kelamin" required>
                <option value="Laki-laki" {{ $siswa->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ $siswa->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
            @error('jenis_kelamin')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>
        <div>
            <label for="no_hp">Nomor HP:</label>
            <input type="text" name="no_hp" id="no_hp" value="{{ $siswa->no_hp }}" required>
            @error('no_hp')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit">Update Siswa</button>
        <a href="{{ route('siswa.index') }}">Batal</a>
    </form>
</body>
</html>