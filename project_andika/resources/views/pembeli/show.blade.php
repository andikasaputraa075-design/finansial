@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>show Data pembeli</center>
                </div>
                <form action="{{route('pembeli.show', $datapembeli->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-1">
                        <label>nama pembeli :</label>
                        <input type="text" class="form-control" name="nama_pembeli" value="{{$datapembeli->nama_pembeli}}" disabled>
                    </div>
                    <div class="mb-1">
                        <label>alamat :</label>
                        <input type="text" class="form-control" name="alamat" value="{{$datapembeli->alamat}}" disabled>
                    </div>
                    
                    <center><a href="{{route('pembeli.index')}}" class="btn btn-primary">Kembali</a></center>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection