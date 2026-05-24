<!DOCTYPE html>
<html>
<head>
    <title>Data Alat</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            margin: 0;
            padding: 30px;
        }

        .container {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        h1 {
            color: #333;
        }

        .btn {
            background: #4f46e5;
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            float: right;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            overflow: hidden;
            border-radius: 10px;
        }

        th {
            background: #4f46e5;
            color: white;
            padding: 12px;
        }

        td {
            padding: 12px;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #f3f4f6;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            color: white;
            font-size: 12px;
        }

        .baik {
            background: #22c55e;
        }

        .rusak {
            background: #ef4444;
        }

        .hapus {
            background: #dc2626;
            color: white;
            padding: 6px 10px;
            border-radius: 6px;
            text-decoration: none;
        }
    </style>

</head>
<body>

<div class="container">

    <h1>Data Alat</h1>

    <a href="#" class="btn">+ Tambah Alat</a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Alat</th>
            <th>Stok</th>
            <th>Kondisi</th>
            <th>Aksi</th>
        </tr>

        <tr>
            <td>1</td>
            <td>Laptop Asus</td>
            <td>10</td>
            <td><span class="badge baik">Baik</span></td>
            <td><a class="hapus" href="#">Hapus</a></td>
        </tr>

        <tr>
            <td>2</td>
            <td>Proyektor Epson</td>
            <td>5</td>
            <td><span class="badge baik">Baik</span></td>
            <td><a class="hapus" href="#">Hapus</a></td>
        </tr>

        <tr>
            <td>3</td>
            <td>Kamera Canon</td>
            <td>3</td>
            <td><span class="badge rusak">Rusak</span></td>
            <td><a class="hapus" href="#">Hapus</a></td>
        </tr>

    </table>

</div>

</body>
</html>