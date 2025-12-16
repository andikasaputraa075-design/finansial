@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>show walikelas</center>
                </div>
                <form action="{{route('kelas.show', $datakelas->no)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-1">
                        <label>nama_walikelas</label>
                        <input type="text" class="form-control" name="nama_kelas" value="{{$datakelas->nama_kelas}}" disabled>
                    </div>
                    <div class="mb-1">
                        <label>jenis_kelamin</label>
                        <input type="text" class="form-control" name="id_walikelas" value="{{$datakelas->id_Walikelas}}" disabled>
                    </div>
                    
                    
                    <a href="{{route('walikelas.show')}}" class="btn btn-primary">back</a>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection