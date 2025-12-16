@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>edit anggota</center>
                </div>
                <form action="{{route('anggota.update', $dataanggota->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-3">
                        <label>nis</label>
                        <input type="text" class="form-control" name="nis" value="{{$dataanggota->nis}}">
                    </div>
                    <div class="mb-3">
                        <label>nama anggota</label>
                        <input type="text" class="form-control" name="nama_anggota" value="{{$dataanggota->nama_anggota}}">
                    </div>
                    <div class="mb-3">
                        <label>kelas</label>
                        <input type="text" class="form-control" name="kelas" value="{{$dataanggota->kelas}}">
                    </div>
                    <div class="mb-3">
                        <label>no telepon</label>
                        <input type="number" class="form-control" name="no_telepon" value="{{$dataanggota->no_telepon}}">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Ubah</button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection