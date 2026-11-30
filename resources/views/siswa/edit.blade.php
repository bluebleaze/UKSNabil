<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label for="nis">NIS:</label>
            <input type="text" name="nis" id="nis" value="{{ $siswa->nis }}" required>
        </div>
        <div>
            <label for="nama">Nama:</label>
            <input type="text" name="nama" id="nama" value="{{ $siswa->nama }}" required>
        </div>
        <div>
            <label for="kelas">Kelas:</label>
            <input type="text" name="kelas" id="kelas" value="{{ $siswa->kelas }}" required>
        </div>
        <div>
            <label for="jenis_kelamin">Jenis Kelamin:</label>
            <select name="jenis_kelamin" id="jenis_kelamin" required>
                <option value="Laki-laki" {{ $siswa->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ $siswa->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>
        <button type="submit">Update Siswa</button>
    </form>
</body>
</html>