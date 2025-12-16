@extends('layouts.app')

@section('content')
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm border-success">
                <div class="card-header bg-success text-white text-center">
                    <h5>Edit Petugas</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('tb_suplier.update', $datatb_suplier->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">KD suplier</label>
                            <input type="text" class="form-control" name="kd_suplier" value="{{$datatb_suplier->kd_suplier}}">
                            @error('kd_suplier')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama suplier</label>
                            <input type="text" class="form-control" name="nama_suplier" value="{{$datatb_suplier->nama_suplier }}">
                            @error('nama_suplier')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No Telepon</label>
                            <input type="number" class="form-control" name="no_telepon" value="{{$datatb_suplier->no_telepon }}">
                            @error('no_telepon')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                       <div class="mb-3">
                            <label class="form-label">Nama obat</label>
                            <input type="number" class="form-control" name="nama_obat" value="{{$datatb_suplier->nama_obat}}">
                            @error('no_telepon')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                         

                       <div class="mb-3">
                            <label class="form-label">jumlah</label>
                            <input type="number" class="form-control" name="jumlah" value="{{$datatb_suplier->jumlah}}">
                            @error('no_telepon')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        

                        <div class="mb-3">
                            <label class="form-label">Alamat suplier</label>
                            <textarea class="form-control" name="alamat_suplier">{{$datatb_suplier->alamat_suplier}}</textarea>
                            @error('alamat')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success">Update suplier</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
