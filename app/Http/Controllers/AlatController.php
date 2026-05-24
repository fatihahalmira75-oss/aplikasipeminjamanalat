<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alat;

class AlatController extends Controller
{
    public function index()
    {
        $alat = Alat::all();
        return view('alat.index', compact('alat'));
    }

    public function create()
    {
        return view('alat.create');
    }

    public function store(Request $request)
    {
        // VALIDASI (WAJIB BIAR AMAN)
        $request->validate([
            'nama_alat' => 'required',
            'stok' => 'required|numeric',
            'kondisi' => 'required',
        ]);

        // SIMPAN DATA
        Alat::create([
            'nama_alat' => $request->nama_alat,
            'stok' => $request->stok,
            'kondisi' => $request->kondisi,
        ]);

        return redirect()->route('alat.index')
                         ->with('success', 'Data berhasil ditambahkan');
    }
}