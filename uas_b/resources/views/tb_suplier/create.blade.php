@extends('layouts.app')

@section('content')

<style>
    body {
        background: linear-gradient(-45deg, #1a73e8, #0d47a1, #42a5f5, #0b1f3a);
        background-size: 400% 400%;
        animation: gradientBG 12s ease infinite;
    }

    @keyframes gradientBG {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .card {
        border-radius: 15px;
        animation: floatCard 4s ease-in-out infinite;
        background: rgba(255, 255, 255, 0.13);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255,255,255,0.2);
    }

    @keyframes floatCard {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }

    .form-control, .form-select, textarea {
        background: rgba(255, 255, 255, 0.15);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.3);
        transition: all 0.3s;
    }

    .form-control:focus, .form-select:focus, textarea:focus {
        background: rgba(255, 255, 255, 0.25);
        box-shadow: 0 0 12px #4dabf7;
        border-color: #90caf9;
        color: white;
    }

    label {
        color: #e3f2fd;
        font-weight: bold;
    }

    .btn-primary {
        background: linear-gradient(45deg, #1e88e5, #42a5f5);
        border: none;
        transition: all 0.4s;
        font-weight: bold;
        letter-spacing: 1px;
        box-shadow: 0 0 10px rgba(66, 165, 245, 0.6);
    }

    .btn-primary:hover {
        background: linear-gradient(45deg, #42a5f5, #90caf9);
        transform: scale(1.05);
        box-shadow: 0 0 20px rgba(144, 202, 249, 0.9);
    }

    .card-header h5 {
        animation: glowText 2s ease-in-out infinite alternate;
    }

    @keyframes glowText {
        from { text-shadow: 0 0 5px #bbdefb; }
        to { text-shadow: 0 0 15px #ffffff; }
    }

    small.text-danger {
        color: #ff8a80 !important;
    }
</style>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card shadow-lg">
                <div class="card-header text-white text-center">
                    <h5>✨ Tambah Supplier ✨</h5>
                </div>

                <div class="card-body text-white">

                    <form action="{{ route('tb_suplier.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label>KD Supplier</label>
                            <input type="text" class="form-control" name="kd_suplier" value="{{ old('kd_suplier') }}">
                            @error('kd_suplier')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label>Nama Supplier</label>
                            <input type="text" class="form-control" name="nama_suplier" value="{{ old('nama_suplier') }}">
                            @error('nama_suplier')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label>No Telepon</label>
                            <input type="text" class="form-control" name="no_telepon" value="{{ old('no_telepon') }}">
                            @error('no_telepon')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>


                        <div class="mb-3">
                            <label>Nama obat</label>
                            <input type="text" class="form-control" name="nama_obat" value="{{ old('nama_obat') }}">
                            @error('nama_obat')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        

                        {{-- Pilih Obat --}}


                        

                        <div class="mb-3">
                            <label>Jumlah</label>
                            <input type="text" class="form-control" name="jumlah" value="{{ old('jumlah') }}">
                            @error('jumlah')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label>Alamat Supplier</label>
                            <textarea class="form-control" name="alamat_suplier" rows="3">{{ old('alamat_suplier') }}</textarea>
                            @error('alamat_suplier')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary py-2">
                                🚀 Simpan Supplier
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
