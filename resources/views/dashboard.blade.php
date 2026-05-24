<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peminjaman Alat</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            background:#eef2ff;
            display:flex;
        }

        .sidebar{
            width:260px;
            min-height:100vh;
            background:linear-gradient(180deg,#0f172a,#1e3a8a);
            padding:30px 20px;
            position:fixed;
            left:0;
            top:0;
            box-shadow:4px 0 20px rgba(0,0,0,0.15);
        }

        .logo{
            color:white;
            font-size:28px;
            font-weight:700;
            margin-bottom:40px;
            text-align:center;
        }

        .menu{
            display:flex;
            flex-direction:column;
            gap:16px;
        }

        .menu a{
            text-decoration:none;
            color:white;
            background:rgba(255,255,255,0.08);
            padding:16px 18px;
            border-radius:14px;
            transition:0.3s;
            font-size:16px;
            font-weight:500;
        }

        .menu a:hover{
            background:#3b82f6;
            transform:translateX(5px);
        }

        .logout{
            background:#ef4444 !important;
            margin-top:20px;
        }

        .logout:hover{
            background:#dc2626 !important;
        }

        .main{
            margin-left:260px;
            width:100%;
            padding:35px;
        }

        .topbar{
            background:white;
            padding:35px;
            border-radius:25px;
            box-shadow:0 8px 20px rgba(0,0,0,0.08);
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:35px;
        }

        .topbar h1{
            color:#0f172a;
            font-size:42px;
            margin-bottom:8px;
        }

        .topbar p{
            color:#64748b;
            font-size:17px;
        }

        .topbar img{
            width:130px;
        }

        .stats{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
            margin-bottom:35px;
        }

        .stat-card{
            background:white;
            padding:25px;
            border-radius:22px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
        }

        .stat-card h3{
            color:#64748b;
            margin-bottom:10px;
            font-size:17px;
        }

        .stat-card h2{
            color:#1e3a8a;
            font-size:36px;
        }

        .card-container{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:25px;
        }

        .card{
            background:white;
            padding:30px;
            border-radius:25px;
            box-shadow:0 10px 20px rgba(0,0,0,0.08);
            transition:0.3s;
            position:relative;
            overflow:hidden;
        }

        .card::before{
            content:'';
            width:100%;
            height:6px;
            background:linear-gradient(90deg,#2563eb,#7c3aed);
            position:absolute;
            top:0;
            left:0;
        }

        .card:hover{
            transform:translateY(-8px);
        }

        .card-icon{
            font-size:45px;
            margin-bottom:15px;
        }

        .card h3{
            color:#0f172a;
            font-size:28px;
            margin-bottom:12px;
        }

        .card p{
            color:#64748b;
            line-height:1.7;
            margin-bottom:22px;
        }

        .card a{
            text-decoration:none;
            background:linear-gradient(90deg,#2563eb,#1d4ed8);
            color:white;
            padding:12px 22px;
            border-radius:12px;
            display:inline-block;
            transition:0.3s;
            font-weight:600;
        }

        .card a:hover{
            transform:scale(1.05);
        }

        .footer{
            text-align:center;
            margin-top:40px;
            color:#64748b;
        }

        @media(max-width:900px){

            .sidebar{
                width:100%;
                height:auto;
                position:relative;
            }

            .main{
                margin-left:0;
            }

            body{
                display:block;
            }

            .topbar{
                flex-direction:column;
                text-align:center;
                gap:20px;
            }

        }

    </style>

</head>
<body>

    <div class="sidebar">

        <div class="logo">
            Peminjaman Alat
        </div>

        <div class="menu">

            <a href="/dashboard">🏠 Dashboard</a>

            <a href="/alat">🛠️ Data Alat</a>

            <a href="/kategori">📁 Kategori</a>

            <a href="/peminjaman">📋 Peminjaman</a>

            <a href="/pengembalian">🔄 Pengembalian</a>

            <a href="/logout" class="logout">
                🚪 Logout
            </a>

        </div>

    </div>

    <div class="main">

        <div class="topbar">

            <div>
                <h1>Dashboard</h1>
                <p>Selamat datang di aplikasi peminjaman alat modern</p>
            </div>

            <img src="https://cdn-icons-png.flaticon.com/512/1055/1055687.png">

        </div>

        <div class="stats">

            <div class="stat-card">
                <h3>Total Alat</h3>
                <h2>25</h2>
            </div>

            <div class="stat-card">
                <h3>Total Peminjaman</h3>
                <h2>15</h2>
            </div>

            <div class="stat-card">
                <h3>Pengembalian</h3>
                <h2>10</h2>
            </div>

            <div class="stat-card">
                <h3>User Aktif</h3>
                <h2>8</h2>
            </div>

        </div>

        <div class="card-container">

            <div class="card">

                <div class="card-icon">🛠️</div>

                <h3>Data Alat</h3>

                <p>
                    Kelola seluruh data alat, stok alat, dan kondisi alat.
                </p>

                <a href="/alat">Buka Menu</a>

            </div>

            <div class="card">

                <div class="card-icon">📁</div>

                <h3>Kategori</h3>

                <p>
                    Kelola kategori alat agar data lebih rapi dan terstruktur.
                </p>

                <a href="/kategori">Buka Menu</a>

            </div>

            <div class="card">

                <div class="card-icon">📋</div>

                <h3>Peminjaman</h3>

                <p>
                    Kelola transaksi peminjaman alat oleh user dan petugas.
                </p>

                <a href="/peminjaman">Buka Menu</a>

            </div>

            <div class="card">

                <div class="card-icon">🔄</div>

                <h3>Pengembalian</h3>

                <p>
                    Kelola data pengembalian alat dan status pengembalian.
                </p>

                <a href="/pengembalian">Buka Menu</a>

            </div>

        </div>

        <div class="footer">
            © 2026 Aplikasi Peminjaman Alat
        </div>

    </div>

</body>
</html>

