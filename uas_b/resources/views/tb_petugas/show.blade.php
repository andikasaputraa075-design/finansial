@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>Show petugas</center>
                </div>
                <form action="{{route('tb_petugas.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-1">
                        <label>kd petugas</label>
                        <input type="text" class="form-control" name="kd_petugas" placeholder="kd_petugas" value="{{$datatb_petugas->kd_petugas}}" disabled>
                        @error('kd_petugas')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                    <div class="mb-1">
                        <label>nama petugas</label>
                        <input type="text" class="form-control" name="nama_petugas" placeholder="nama_petugas" value="{{$datatb_petugas->nama_pengguna}}" disabled>
                        @error('nama_petugas')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                    <div class="mb-1">
                        <label>no telepon</label>
                        <input type="number" class="form-control" name="no_telepon" placeholder="username" value="{{$datatb_petugas->no_telepon}}" disabled>
                        @error('no_telepon')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                    <div class="mb-1">
                        <label>jenis kelamin</label>
                        <input type="text" class="form-control" name="jenis_kelamin" placeholder="password" value="{{$datatb_petugas->jenis_kelamin}}" disabled>
                        @error('jenis_kelamin')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                    <div class="mb-1">
                        <label>alamat</label>
                        <input type="text" class="form-control" name="alamat" placeholder="email" value="{{$datatb_petugas->alamat}}" disabled>
                        @error('alamat')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                    
                    
                        <div class="text-center">
                        <a href="{{ route('tb_petugas.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection