<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h5>Riwayat Pemakaian Obat {{ $obat->nama_obat }}</h5> 
    <table border="1">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Tanggal Kunjungan</th>
                <th>Jumlah Obat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($obat->kunjungans as $index => $kunjungan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $kunjungan->siswa->nama }}</td>
                    <td>{{ $kunjungan->tanggal_kunjungan }}</td>
                    <td>{{ $kunjungan->jumlah_obat }}</td>
                </tr>
            @endforeach
        </tbody>
</body>
</html>