<!DOCTYPE html>
<html>
<head>
    <title>Katalog Buku</title>
    <style>
        body{
            font-family: Arial;
        }

        table{
            width:100%;
            border-collapse: collapse;
        }

        th,td{
            border:1px solid black;
            padding:8px;
        }

        h2{
            text-align:center;
        }
    </style>
</head>
<body>

<h2>Laporan Katalog Buku</h2>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Pengarang</th>
            <th>Tahun Terbit</th>
        </tr>
    </thead>

    <tbody>
        @foreach($bukus as $buku)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $buku->judul }}</td>
            <td>{{ $buku->pengarang }}</td>
            <td>{{ $buku->tahun_terbit }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>