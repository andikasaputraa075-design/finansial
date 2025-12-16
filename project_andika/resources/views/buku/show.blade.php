@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>show Data buku</center>
                </div>
                <form action="{{route('buku.show', $databuku->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-1">
                        <label>kode buku :</label>
                        <input type="text" class="form-control" name="nama_petugas" value="{{$databuku->kode_buku}}" disabled>
                    </div>
                    <div class="mb-1">
                        <label>judul :</label>
                        <input type="text" class="form-control" name="judul" value="{{$databuku->judul}}" disabled>
                    </div>
                    <div class="mb-1">
                        <label>pengarang :</label>
                        <input type="text" class="form-control" name="pengarang" value="{{$databuku->pengarang}}" disabled>
                    </div>
                    <div class="mb-1">
                        <label>penerbit</label>
                        <input type="text" class="form-control" name="penerbit" value="{{$databuku->penerbit}}" disabled>
                    </div>

                    <div class="mb-1">
                        <label>tahun_terbit</label>
                        <input type="text" class="form-control" name="tahun_terbit" value="{{$databuku->tahun_terbit}}" disabled>
                    </div>

                    <div class="mb-1">
                        <label>stok</label>
                        <input type="text" class="form-control" name="stok" value="{{$databuku->stok}}" disabled>
                    </div>

                    <div class="mb-1">
                        <label>cover</label>
                        <input type="text" class="form-control" name="cover" value="{{$databuku->cover}}" disabled>
                    </div>
                    
                    <center><a href="{{route('buku.index')}}" class="btn btn-primary">Kembali</a></center>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection