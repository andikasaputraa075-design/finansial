@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>show Data pembeli</center>
                </div>
                <form action="{{route('anggota.show', $dataanggota->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-1">
                        <label>nis :</label>
                        <input type="text" class="form-control" name="nis" value="{{$dataanggota->nis}}" disabled>
                    </div>
                    <div class="mb-1">
                        <label>nama anggota </label>
                        <input type="text" class="form-control" name="nama_anggota" value="{{$dataanggota->nama_anggota}}" disabled>
                    </div>
                    <div class="mb-1">
                        <label>kelas :</label>
                        <input type="text" class="form-control" name="kelas" value="{{$dataanggota->kelas}}" disabled>
                    </div>
                    <div class="mb-1">
                        <label>no telepon</label>
                        <input type="number" class="form-control" name="number" value="{{$dataanggota->no_telepon}}" disabled>
                    </div>
                    
                    <center><a href="{{route('anggota.index')}}" class="btn btn-primary">Kembali</a></center>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection