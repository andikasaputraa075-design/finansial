@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>show suplier</center>
                </div>
                <form action="{{route('suplier.show', $datasuplier->no)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-1">
                        <label>nama_suplier</label>
                        <input type="text" class="form-control" name="nama_suplier" value="{{$datasuplier->nama_suplier}}" disabled>
                    </div>
                    <div class="mb-1">
                        <label>alamat</label>
                        <input type="text" class="form-control" name="alamat" value="{{$datasuplier->alamat}}" disabled>
                    </div>
                    
                    
                    <a href="{{route('suplier.show')}}" class="btn btn-primary">back</a>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection