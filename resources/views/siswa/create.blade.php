<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Siswa</title>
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

    <form action="{{ route('siswa.store') }}" method="POST">
        @csrf
        <div>
            <label for="nama">Nama:</label>
            <input type="text" name="nama" id="nama" required>
            @error('nama')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>
        <div>
            <label for="kelas">Kelas:</label>
            <input type="text" name="kelas" id="kelas" required>
            @error('kelas')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>
        <div>
            <label for="jurusan">Jurusan:</label>
            <select name="jurusan" id="jurusan" required>
                <option value="PPLG">PPLG</option>
                <option value="TJKT">TJKT</option>
                <option value="DKV">DKV</option>
                <option value="ANIMASI">ANIMASI</option>
            </select>
            @error('jurusan')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>
        <div>
            <label for="jenis_kelamin">Jenis Kelamin:</label>
            <select name="jenis_kelamin" id="jenis_kelamin" required>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
            @error('jenis_kelamin')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>
        <div>
            <label for="no_hp">Nomor HP:</label>
            <input type="text" name="no_hp" id="no_hp" required>
            @error('no_hp')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit">Create Siswa</button>
        <a href="{{ route('siswa.index') }}">Batal</a>
    </form>
</body>
</html>