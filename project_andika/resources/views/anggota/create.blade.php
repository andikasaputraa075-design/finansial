@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>tambahkan anggota</center>
                </div>
                <form action="{{route('anggota.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-1">
                        <label>nis</label>
                        <input type="text" class="form-control" name="nis" placeholder="nis">
                        @error('nis')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                    <div class="mb-1">
                        <label>nama anggota</label>
                        <input type="text" class="form-control" name="nama_anggota" placeholder="nama_anggota">
                        @error('nama_anggota')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                    <div class="mb-1">
                        <label>password</label>
                        <input type="number" class="form-control" name="password" placeholder="password">
                        @error('password')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                    <div class="mb-1">
                        <label>kelas</label>
                        <input type="text" class="form-control" name="kelas" placeholder="kelas">
                        @error('kelas')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                    <div class="mb-1">
                        <label>no telepon</label>
                        <input type="number" class="form-control" name="no_telepon" placeholder="no telepon">
                        @error('no_telepon')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                    
                    
                    <button type="submit" class="btn btn-primary">add</button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection