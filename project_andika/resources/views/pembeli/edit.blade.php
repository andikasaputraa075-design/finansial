@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>edit pembeli</center>
                </div>
                <form action="{{route('pembeli.update', $datapembeli->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-3">
                        <label>nama pembeli</label>
                        <input type="text" class="form-control" name="nama_pembeli" value="{{$datapembeli->nama_pembeli}}">
                    </div>
                    <div class="mb-3">
                        <label>alamat</label>
                        <input type="text" class="form-control" name="alamat" value="{{$datapembeli->alamat}}">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Ubah</button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection