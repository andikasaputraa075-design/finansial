@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>show Data pembeli</center>
                </div>
                <form action="{{route('petugas.show', $datapetugas->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-1">
                        <label>nama petugas :</label>
                        <input type="text" class="form-control" name="nama_petugas" value="{{$datapetugas->nama_petugas}}" disabled>
                    </div>
                    <div class="mb-1">
                        <label>username :</label>
                        <input type="text" class="form-control" name="username" value="{{$datapetugas->username}}" disabled>
                    </div>
                    <div class="mb-1">
                        <label>password :</label>
                        <input type="text" class="form-control" name="password" value="{{$datapetugas->password}}" disabled>
                    </div>
                    <div class="mb-1">
                        <label>email :</label>
                        <input type="text" class="form-control" name="email" value="{{$datapetugas->email}}" disabled>
                    </div>
                    
                    <center><a href="{{route('petugas.index')}}" class="btn btn-primary">Kembali</a></center>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection