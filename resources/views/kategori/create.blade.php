<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#f1f5f9;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .card{
            width:450px;
            background:white;
            padding:35px;
            border-radius:20px;
            box-shadow:0 5px 20px rgba(0,0,0,0.1);
        }

        h1{
            margin-bottom:25px;
            color:#0f172a;
            text-align:center;
        }

        .form-group{
            margin-bottom:20px;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-weight:bold;
            color:#334155;
        }

        input{
            width:100%;
            padding:14px;
            border:1px solid #cbd5e1;
            border-radius:10px;
            font-size:15px;
        }

        input:focus{
            outline:none;
            border-color:#2563eb;
        }

        .btn{
            width:100%;
            padding:14px;
            border:none;
            background:#2563eb;
            color:white;
            font-size:16px;
            border-radius:10px;
            cursor:pointer;
            transition:0.3s;
        }

        .btn:hover{
            background:#1d4ed8;
        }

        .back{
            display:block;
            text-align:center;
            margin-top:15px;
            text-decoration:none;
            color:#64748b;
        }

        .back:hover{
            color:#2563eb;
        }

    </style>

</head>
<body>

    <div class="card">

        <h1>Tambah Kategori</h1>

        <form action="/kategori" method="POST">

            @csrf

            <div class="form-group">
                <label>Nama Kategori</label>

                <input type="text" 
                       name="nama_kategori"
                       placeholder="Masukkan nama kategori"
                       required>
            </div>

            <button type="submit" class="btn">
                Simpan Kategori
            </button>

        </form>

        <a href="/kategori" class="back">
            ← Kembali ke Data Kategori
        </a>

    </div>

</body>
</html>