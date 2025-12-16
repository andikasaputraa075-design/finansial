@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Detail Supplier</h4>
                </div>
                <div class="card-body">
                    <form>
                        @csrf
                        <!-- Kode Supplier -->
                        <div class="mb-3">
                            <label class="form-label">Kode Supplier</label>
                            <input type="text" class="form-control" name="kd_suplier" 
                                value="{{ $datatb_suplier->kd_suplier }}" disabled>
                            @error('kd_suplier')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Nama Supplier -->
                        <div class="mb-3">
                            <label class="form-label">Nama Supplier</label>
                            <input type="text" class="form-control" name="nama_suplier" 
                                value="{{ $datatb_suplier->nama_suplier }}" disabled>
                            @error('nama_suplier')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- No Telepon -->
                        <div class="mb-3">
                            <label class="form-label">No Telepon</label>
                            <input type="number" class="form-control" name="no_telepon" 
                                value="{{ $datatb_suplier->no_telepon }}" disabled>
                            @error('no_telepon')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Nama Obat -->
                        <div class="mb-3">
                            <label class="form-label">Nama Obat</label>
                            <input type="text" class="form-control" name="nama_obat" 
                                value="{{ $datatb_suplier->nama_obat }}" disabled>
                            @error('nama_obat')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>


                        <!-- Jumlah -->
                        <div class="mb-3">
                            <label class="form-label">Jumlah</label>
                            <input type="text" class="form-control" name="jumlah" 
                                value="{{ $datatb_suplier->jumlah }}" disabled>
                            @error('jumlah')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Alamat Supplier -->
                        <div class="mb-3">
                            <label class="form-label">Alamat Supplier</label>
                            <input type="text" class="form-control" name="alamat_suplier" 
                                value="{{ $datatb_suplier->alamat_suplier }}" disabled>
                            @error('alamat_suplier')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Tombol Kembali -->
                        <div class="text-center mt-4">
                            <a href="{{ route('tb_suplier.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
