@extends('layouts.app')

@section('content')

<style>
    body{
        background: linear-gradient(135deg,#dbeafe,#f0f9ff);
    }

    .card-kategori{
        border: none;
        border-radius: 25px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .title-page{
        font-size: 42px;
        font-weight: 800;
        color: #1e3a8a;
    }

    .btn-custom{
        border-radius: 14px;
        padding: 10px 22px;
        font-weight: 600;
        transition: .3s;
    }

    .btn-back{
        background: #64748b;
        color: white;
    }

    .btn-back:hover{
        background: #475569;
        color: white;
        transform: translateY(-2px);
    }

    .btn-add{
        background: linear-gradient(135deg,#2563eb,#4f46e5);
        color: white;
    }

    .btn-add:hover{
        background: linear-gradient(135deg,#1d4ed8,#4338ca);
        color: white;
        transform: translateY(-2px);
    }

    table thead{
        background: linear-gradient(135deg,#2563eb,#4f46e5);
        color: white;
    }

    table thead th{
        border: none !important;
        padding: 20px !important;
        font-size: 17px;
    }

    table tbody td{
        padding: 22px 20px !important;
        vertical-align: middle;
    }

    .badge-status{
        background: linear-gradient(135deg,#22c55e,#16a34a);
        color: white;
        padding: 10px 18px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 600;
    }

    .btn-hapus{
        background: linear-gradient(135deg,#ef4444,#dc2626);
        border: none;
        color: white;
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: 600;
        transition: .3s;
    }

    .btn-hapus:hover{
        transform: scale(1.05);
        background: linear-gradient(135deg,#dc2626,#b91c1c);
    }
</style>

<div class="container py-5">

    <div class="card card-kategori p-4">

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">

            <h1 class="title-page">
                Data Kategori
            </h1>

            <div class="d-flex gap-3">

                <a href="/" class="btn btn-custom btn-back">
                    Kembali
                </a>

                <a href="{{ route('kategori.create') }}" class="btn btn-custom btn-add">
                    + Tambah Kategori
                </a>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($kategori as $item)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $item->nama_kategori }}
                        </td>

                        <td>
                            <span class="badge-status">
                                Aktif
                            </span>
                        </td>

                        <td>

                            <form action="{{ route('kategori.destroy', $item->id) }}" method="POST">

                                @csrf
                                @method('DELETE')

                                <button class="btn-hapus">
                                    Hapus
                                </button>

                            </form>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection 
<style>

    body{
        min-height: 100vh;
        background:
        linear-gradient(rgba(0,0,0,0.15), rgba(0,0,0,0.15)),
        linear-gradient(135deg,#2563eb,#7c3aed,#06b6d4);

        background-attachment: fixed;
        font-family: 'Segoe UI', sans-serif;
    }

    .card-kategori{
        border: none;
        border-radius: 30px;
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(10px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        overflow: hidden;
    }

    .title-page{
        font-size: 52px;
        font-weight: 800;
        background: linear-gradient(135deg,#2563eb,#7c3aed);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .btn-custom{
        border-radius: 15px;
        padding: 12px 25px;
        font-weight: 700;
        transition: 0.3s;
        border: none;
    }

    .btn-back{
        background: linear-gradient(135deg,#64748b,#475569);
        color: white;
    }

    .btn-back:hover{
        transform: translateY(-3px);
        color: white;
    }

    .btn-add{
        background: linear-gradient(135deg,#2563eb,#4f46e5);
        color: white;
        box-shadow: 0 8px 20px rgba(79,70,229,0.4);
    }

    .btn-add:hover{
        transform: translateY(-3px) scale(1.03);
        color: white;
    }

    .table{
        border-collapse: separate;
        border-spacing: 0 15px;
    }

    .table thead th{
        background: linear-gradient(135deg,#2563eb,#4f46e5);
        color: white;
        border: none;
        padding: 20px;
        font-size: 18px;
    }

    .table thead th:first-child{
        border-top-left-radius: 15px;
        border-bottom-left-radius: 15px;
    }

    .table thead th:last-child{
        border-top-right-radius: 15px;
        border-bottom-right-radius: 15px;
    }

    .table tbody tr{
        background: white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        border-radius: 15px;
        transition: 0.3s;
    }

    .table tbody tr:hover{
        transform: scale(1.01);
    }

    .table tbody td{
        padding: 22px 20px;
        vertical-align: middle;
        border: none;
    }

    .table tbody td:first-child{
        border-top-left-radius: 15px;
        border-bottom-left-radius: 15px;
    }

    .table tbody td:last-child{
        border-top-right-radius: 15px;
        border-bottom-right-radius: 15px;
    }

    .badge-status{
        background: linear-gradient(135deg,#22c55e,#16a34a);
        color: white;
        padding: 10px 20px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 700;
        box-shadow: 0 5px 15px rgba(34,197,94,0.4);
    }

    .btn-hapus{
        background: linear-gradient(135deg,#ef4444,#dc2626);
        border: none;
        color: white;
        border-radius: 12px;
        padding: 10px 22px;
        font-weight: 700;
        transition: .3s;
        box-shadow: 0 5px 15px rgba(239,68,68,0.4);
    }

    .btn-hapus:hover{
        transform: scale(1.05);
        color: white;
    }

</style>
