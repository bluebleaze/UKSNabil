<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Semua Kunjungan UKS</title>
    <style>
        body {
            font-family: sans-serif;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Laporan Semua Kunjungan UKS</h1>

    <table>
        <thead>
            <tr>
                <td>Nama Siswa</td>
                <td>Kelas</td>
                <td>Jurusan</td>
                <td>Nama Obat</td>
                <td>Tanggal Kunjungan</td>
                <td>Jumlah Obat</td>
                <td>Keluhan</td>
            </tr>
        </thead>
        <tbody>
            @foreach($kunjungans as $kunjungan)
                <tr>
                    <td>{{ $kunjungan->siswa->nama }}</td>
                    <td>{{ $kunjungan->siswa->kelas }}</td>
                    <td>{{ $kunjungan->siswa->jurusan }}</td>
                    <td>{{ $kunjungan->obat->nama_obat }}</td>
                    <td>{{ $kunjungan->tanggal_kunjungan }}</td>
                    <td>{{ $kunjungan->jumlah_obat }}</td>
                    <td>{{ $kunjungan->keluhan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
