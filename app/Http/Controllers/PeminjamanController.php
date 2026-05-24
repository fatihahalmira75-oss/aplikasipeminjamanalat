<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Alat;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with('alat')->get();

        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $alat = Alat::all();

        return view('peminjaman.create', compact('alat'));
    }

    public function store(Request $request)
    {
        Peminjaman::create([
            'nama_peminjam' => $request->nama_peminjam,
            'alat_id' => $request->alat_id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'Dipinjam'
        ]);

        return redirect('/peminjaman');
    }
}