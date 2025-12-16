@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <center>show Obat</center>
                </div>
                <div class="card-body">
                    <form action="{{ route('tb_obat.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label>kd obat</label>
                            <input type="text" class="form-control" name="kd_obat" placeholder="kd obat" disabled>
                            @error('kd_obat')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label>nama obat</label>
                            <input type="text" class="form-control" name="nama_obat" placeholder="nama obat" disabled>
                            @error('nama_obat')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label>jenis obat</label>
                            <input type="text" class="form-control" name="jenis_obat" placeholder="jenis obat" disabled>
                            @error('jenis_obat')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label>bentuk obat</label>
                            <input type="text" class="form-control" name="bentuk_obat" placeholder="bentuk obat" disabled>
                            @error('bentuk_obat')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label>harga</label>
                            <input type="text" class="form-control" name="harga" placeholder="harga" disabled>
                            @error('harga')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label>kd suplier</label>
                            <input type="text" class="form-control" name="kd_suplier" placeholder="kd suplier" disabled>
                            @error('kd_suplier')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="text-center">
                           
                            <a href="{{ route('tb_obat.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
