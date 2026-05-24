<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Peminjaman</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #74ebd5, #9face6);
      margin: 0;
      padding: 30px;
    }

    .container {
      background: rgba(255, 255, 255, 0.95);
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      max-width: 800px;
      margin: auto;
    }

    h2 {
      color: #333;
      margin-bottom: 15px;
    }

    .btn {
      background: #4CAF50;
      color: white;
      padding: 10px 18px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      margin-bottom: 15px;
      font-size: 14px;
    }

    .btn:hover {
      background: #45a049;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      overflow: hidden;
      border-radius: 10px;
    }

    th {
      background: #6c63ff;
      color: white;
      padding: 12px;
    }

    td {
      padding: 12px;
      text-align: center;
      background: #f9f9f9;
    }

    tr:nth-child(even) td {
      background: #eef2ff;
    }

    tr:hover td {
      background: #dfe7fd;
      transition: 0.3s;
    }

    .status-pinjam {
      color: #e67e22;
      font-weight: bold;
    }

    .status-kembali {
      color: #27ae60;
      font-weight: bold;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Data Peminjaman</h2>

    <button class="btn">+ Tambah</button>

    <table>
      <tr>
        <th>No</th>
        <th>Peminjam</th>
        <th>Nama Alat</th>
        <th>Jumlah</th>
        <th>Status</th>
      </tr>

      <tr>
        <td>1</td>
        <td>Andi</td>
        <td>Laptop Asus</td>
        <td>2</td>
        <td class="status-pinjam">Dipinjam</td>
      </tr>

      <tr>
        <td>2</td>
        <td>Budi</td>
        <td>Proyektor</td>
        <td>1</td>
        <td class="status-kembali">Dikembalikan</td>
      </tr>
    </table>
  </div>

</body>
</html>