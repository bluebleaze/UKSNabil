<x-layouts.custom title="Edit Siswa">
    <div class="card-header">
        <h1 class="card-title">Edit Siswa</h1>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" value="{{ $siswa->nama }}" required placeholder="Nama lengkap" class="form-input">
                    @error('nama') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" name="kelas" value="{{ $siswa->kelas }}" required placeholder="Contoh: 11R1" class="form-input">
                    @error('kelas') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Jurusan</label>
                    <select name="jurusan" required class="form-input">
                        <option value="PPLG" {{ $siswa->jurusan == 'PPLG' ? 'selected' : '' }}>PPLG</option>
                        <option value="TJKT" {{ $siswa->jurusan == 'TJKT' ? 'selected' : '' }}>TJKT</option>
                        <option value="DKV" {{ $siswa->jurusan == 'DKV' ? 'selected' : '' }}>DKV</option>
                        <option value="ANIMASI" {{ $siswa->jurusan == 'ANIMASI' ? 'selected' : '' }}>ANIMASI</option>
                    </select>
                    @error('jurusan') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" required class="form-input">
                        <option value="Laki-laki" {{ $siswa->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ $siswa->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Nomor HP</label>
                <input type="text" name="no_hp" value="{{ $siswa->no_hp }}" required placeholder="08xxxxxxxxxx" maxlength="13" class="form-input">
                @error('no_hp') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="actions" style="margin-top: 24px;">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.custom>