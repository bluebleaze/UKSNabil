<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Obat UKS</title>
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
    <h1>Laporan Data Obat UKS</h1>

    <table>
        <thead>
            <tr>
                <td>Nama Obat</td>
                <td>Kategori</td>
                <td>Jumlah Stok</td>
                <td>Satuan</td>
                <td>Tanggal Kadaluarsa</td>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $obat)
                <tr>
                    <td>{{ $obat->nama_obat }}</td>
                    <td>{{ $obat->kategori }}</td>
                    <td>{{ $obat->jumlah_stok }}</td>
                    <td>{{ $obat->satuan }}</td>
                    <td>{{ $obat->tanggal_kadaluarsa }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>