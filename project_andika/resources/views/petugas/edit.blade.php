@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>edit petugas</center>
                </div>
                <form action="{{route('petugas.update', $datapetugas->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-3">
                        <label>nama petugas</label>
                        <input type="text" class="form-control" name="nama_petugas" value="{{$datapetugas->nama_petugas}}">
                    </div>
                    <div class="mb-3">
                        <label>username</label>
                        <input type="text" class="form-control" name="username" value="{{$datapetugas->username}}">
                    </div>
                    <div class="mb-3">
                        <label>password</label>
                        <input type="text" class="form-control" name="password" value="{{$datapetugas->password}}">
                    </div>
                    <div class="mb-3">
                        <label>email</label>
                        <input type="text" class="form-control" name="email" value="{{$datapetugas->email}}">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Ubah</button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection