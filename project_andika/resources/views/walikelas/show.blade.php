@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>show Data walikelas</center>
                </div>
                <form action="{{route('walikelas.show', $walikelas->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-1">
                        <label>nama walikelas :</label>
                        <input type="text" class="form-control" name="title" value="{{$walikelas->nama_walikelas}}" disabled>
                    </div>
                    <div class="mb-1">
                        <label>jenis kelamin :</label>
                        <input type="text" class="form-control" name="content" value="{{$walikelas->jenis_kelamin}}" disabled>
                    </div>

                     <div class="mb-3">
                        <label>Tambahkan foto</label>
                        <input type="file" class="form-control" name="foto" value="{{$walikelas->foto}}" disabled>
                    </div>
                    
                    
                    <center><a href="{{route('walikelas.index')}}" class="btn btn-primary">Kembali</a></center>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection