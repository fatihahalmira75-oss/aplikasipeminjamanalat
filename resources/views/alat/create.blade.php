@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow-sm border-0 rounded-4 mt-4">
        <div class="card-body p-4">

            <h2 class="text-center mb-4 fw-bold text-primary">
                Tambah alat
            </h2>

            <form action="{{ route('alat.store') }}" method="POST">
                @csrf

                {{-- Nama alat --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama alat
                    </label>

                    <input
                        type="text"
                        name="nama_alat"
                        class="form-control rounded-3"
                        placeholder="Masukkan nama alat"
                        required
                    >
                </div>

                {{-- Stok --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Stok
                    </label>

                    <input
                        type="number"
                        name="stok"
                        class="form-control rounded-3"
                        placeholder="Masukkan jumlah stok"
                        required
                    >
                </div>

                {{-- Kondisi --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Kondisi
                    </label>

                    <select
                        name="kondisi"
                        class="form-select rounded-3"
                        required
                    >
                        <option value="">-- Pilih Kondisi --</option>
                        <option value="Baik">Baik</option>
                        <option value="Rusak">Rusak</option>
                        <option value="Perlu Perbaikan">Perlu Perbaikan</option>
                    </select>
                </div>

                {{-- Tombol --}}
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary rounded-3">
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection