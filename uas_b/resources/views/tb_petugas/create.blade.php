@extends('layouts.app')

@section('content')

{{-- 🔥 CSS NEON CYBER UI --}}
<style>
    /* Animated Gradient Background */
    body {
        background: linear-gradient(-45deg, #000428, #004e92, #0f2027, #203a43);
        background-size: 400% 400%;
        animation: bgMove 12s ease infinite;
        color: white;
    }

    @keyframes bgMove {
        0% {background-position: 0% 50%;}
        50% {background-position: 100% 50%;}
        100% {background-position: 0% 50%;}
    }

    /* Floating Glass Card */
    .cyber-card {
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(12px);
        border-radius: 18px;
        border: 1px solid rgba(0, 255, 255, 0.3);
        animation: floatCard 4s ease-in-out infinite;
        box-shadow: 0 0 25px rgba(0, 255, 255, 0.4);
    }

    @keyframes floatCard {
        0% {transform: translateY(0);}
        50% {transform: translateY(-10px);}
        100% {transform: translateY(0);}
    }

    /* Header Neon */
    .cyber-header {
        background: rgba(0, 200, 255, 0.25);
        border-bottom: 1px solid rgba(0, 255, 255, 0.5);
        text-shadow: 0 0 10px cyan;
        animation: headerGlow 2s infinite alternate;
    }

    @keyframes headerGlow {
        from { text-shadow: 0 0 5px cyan; }
        to { text-shadow: 0 0 18px white; }
    }

    /* Neon Input */
    .form-control, .form-select, textarea {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(0,255,255,0.3);
        color: cyan;
        transition: 0.3s;
    }

    .form-control:focus, .form-select:focus, textarea:focus {
        border-color: cyan;
        box-shadow: 0 0 15px cyan;
        background: rgba(255,255,255,0.2);
        color: white;
    }

    label { color: #b3ecff; font-weight: bold; }

    /* Neon Button */
    .btn-neon {
        background: rgba(0, 230, 255, 0.3);
        border: 1px solid cyan;
        color: white;
        font-weight: bold;
        letter-spacing: 1px;
        box-shadow: 0 0 12px cyan;
        transition: 0.4s;
        animation: btnPulse 2s infinite ease-in-out;
    }

    @keyframes btnPulse {
        0% { box-shadow: 0 0 12px cyan; }
        50% { box-shadow: 0 0 25px cyan; }
        100% { box-shadow: 0 0 12px cyan; }
    }

    .btn-neon:hover {
        transform: scale(1.07);
        background: cyan;
        color: #002b36;
        box-shadow: 0 0 30px cyan;
    }

</style>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card cyber-card shadow-lg">
                <div class="card-header cyber-header text-center text-white">
                    <h4>⚡ Tambah Petugas Cyber Data ⚡</h4>
                </div>

                <div class="card-body">

                    <form action="{{ route('tb_petugas.store') }}" method="POST">
                        @csrf

                        {{-- KD Petugas --}}
                        <div class="mb-3">
                            <label>KD Petugas</label>
                            <input type="text" class="form-control" name="kd_petugas" placeholder="Masukkan KD Petugas">
                            @error('kd_petugas')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Nama Petugas --}}
                        <div class="mb-3">
                            <label>Nama Petugas</label>
                            <input type="text" class="form-control" name="nama_petugas" placeholder="Masukkan Nama Petugas">
                            @error('nama_petugas')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- No Telepon --}}
                        <div class="mb-3">
                            <label>No Telepon</label>
                            <input type="number" class="form-control" name="no_telepon" placeholder="Masukkan No Telepon">
                            @error('no_telepon')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Jenis Kelamin --}}
                        <div class="mb-3">
                            <label>Jenis Kelamin</label>
                            <select class="form-select" name="jenis_kelamin">
                                <option value="" disabled selected>Pilih Jenis Kelamin</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                            @error('jenis_kelamin')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Alamat --}}
                        <div class="mb-3">
                            <label>Alamat</label>
                            <textarea class="form-control" name="alamat" placeholder="Masukkan Alamat"></textarea>
                            @error('alamat')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- BUTTON --}}
                        <div class="d-grid">
                            <button type="submit" class="btn btn-neon py-2">
                                🚀 Tambahkan Petugas
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
