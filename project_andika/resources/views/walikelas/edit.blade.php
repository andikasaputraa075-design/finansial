@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>Edit Walikelas</center>
                </div>
                <form action="{{route('walikelas.update', $walikelas->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-3">
                        <label>Nama Walikelas :</label>
                        <input type="text" class="form-control" name="nama_walikelas" value="{{$walikelas->nama_walikelas}}">
                    </div>
                    <div class="mb-3">
                        <label>Jenis Kelamin :</label>
                        <input type="radio"  name="jenis_kelamin" value="Laki-laki">Laki-laki
                        <input type="radio"  name="jenis_kelamin" value="Perempuan">Perempuan
                    </div>

                    <div class="mb-3">
                        <label>Tambahkan Foto :</label>
                        <input type="file" class="form-control" name="foto" value="{{$walikelas->foto}}">
                    </div>
                    
                    
                    <center><button type="submit" class="btn btn-primary">Perubahan</button></center>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection