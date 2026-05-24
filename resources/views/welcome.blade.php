<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Alat</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#f8fafc;
        }

        .navbar{
            background:#0f172a;
            padding:20px 60px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .logo{
            color:white;
            font-size:24px;
            font-weight:bold;
        }

        .menu a{
            color:white;
            text-decoration:none;
            margin-left:20px;
        }

        .btn-login{
            background:#2563eb;
            padding:10px 20px;
            border-radius:8px;
        }

        .hero{
            height:90vh;
            display:flex;
            align-items:center;
            justify-content:center;
            text-align:center;
            padding:20px;
        }

        .hero-content h1{
            font-size:55px;
            color:#0f172a;
            margin-bottom:20px;
        }

        .hero-content p{
            font-size:20px;
            color:#64748b;
            margin-bottom:30px;
        }

        .hero-content a{
            text-decoration:none;
            background:#2563eb;
            color:white;
            padding:15px 30px;
            border-radius:10px;
            font-size:18px;
        }

        .hero-content a:hover{
            background:#1d4ed8;
        }

    </style>

</head>
<body>

    <div class="navbar">

        <div class="logo">
            Peminjaman Alat
        </div>

        <div class="menu">
            <a href="/">Home</a>
            <a href="/login" class="btn-login">Login</a>
        </div>

    </div>

    <div class="hero">

        <div class="hero-content">

            <h1>Aplikasi Peminjaman Alat</h1>

            <p>
                Sistem peminjaman alat berbasis Laravel
                untuk mempermudah pengelolaan alat.
            </p>

            <a href="/login">
                Masuk Sekarang
            </a>

        </div>

    </div>

</body>
</html>