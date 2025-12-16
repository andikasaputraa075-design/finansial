@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <center>Edit Obat</center>
                </div>
                <div class="card-body">
                    <!-- Pastikan route update dikasih ID obat -->
                    <form action="{{ route('tb_obat.update', $datatb_obat->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') <!-- PUT wajib untuk update -->

                        <div class="mb-3">
                            <label for="kd_obat" class="form-label">Kode Obat</label>
                            <input type="text" class="form-control @error('kd_obat') is-invalid @enderror" 
                                   name="kd_obat" id="kd_obat" placeholder="Kode Obat" value="{{ old('kd_obat', $datatb_obat->kd_obat) }}">
                            @error('kd_obat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nama_obat" class="form-label">Nama Obat</label>
                            <input type="text" class="form-control @error('nama_obat') is-invalid @enderror" 
                                   name="nama_obat" id="nama_obat" placeholder="Nama Obat" value="{{ old('nama_obat', $datatb_obat->nama_obat) }}">
                            @error('nama_obat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="jenis_obat" class="form-label">Jenis Obat</label>
                            <input type="text" class="form-control @error('jenis_obat') is-invalid @enderror" 
                                   name="jenis_obat" id="jenis_obat" placeholder="Jenis Obat" value="{{ old('jenis_obat', $datatb_obat->jenis_obat) }}">
                            @error('jenis_obat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="bentuk_obat" class="form-label">Bentuk Obat</label>
                            <input type="text" class="form-control @error('bentuk_obat') is-invalid @enderror" 
                                   name="bentuk_obat" id="bentuk_obat" placeholder="Bentuk Obat" value="{{ old('bentuk_obat', $datatb_obat->bentuk_obat) }}">
                            @error('bentuk_obat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="harga" class="form-label">Harga</label>
                            <input type="text" class="form-control @error('harga') is-invalid @enderror" 
                                   name="harga" id="harga" placeholder="Harga" value="{{ old('harga', $datatb_obat->harga) }}">
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kd_suplier" class="form-label">Kode Suplier</label>
                            <input type="text" class="form-control @error('kd_suplier') is-invalid @enderror" 
                                   name="kd_suplier" id="kd_suplier" placeholder="Kode Suplier" value="{{ old('kd_suplier', $datatb_obat->kd_suplier) }}">
                            @error('kd_suplier')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('tb_obat.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>
                        </div>

                    </form>
                </div> <!-- card-body -->
            </div> <!-- card -->
        </div> <!-- col-md-7 -->
    </div> <!-- row -->
</div> <!-- container -->
@endsection
