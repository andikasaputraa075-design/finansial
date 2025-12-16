@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>edit suplier</center>
                </div>
                <form action="{{route('suplier.update', $datasuplier->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-3">
                        <label>nama suplier</label>
                        <input type="text" class="form-control" name="nama_suplier" value="{{$datasuplier->nama_suplier}}">
                    </div>
                    <div class="mb-3">
                        <label>alamat</label>
                        <input type="text" class="form-control" name="alamat" value="{{$datasuplier->alamat}}">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Ubah</button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection