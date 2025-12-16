@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-13">
            <div class="card">
                <div class="card-header">
                    <center>edit pembeli</center>
                </div>
                <form action="{{route('buku.update', $databuku->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-3">
                        <label>kode buku</label>
                        <input type="number" class="form-control" name="kode_buku" value="{{$databuku->kode_buku}}">
                    </div>
                    <div class="mb-3">
                        <label>judul</label>
                        <input type="text" class="form-control" name="judul" value="{{$databuku->judul}}">
                    </div>
                    <div class="mb-3">
                        <label>pengarang</label>
                        <input type="text" class="form-control" name="pengarang" value="{{$databuku->pengarang}}">
                    </div>
                    <div class="mb-3">
                        <label>penerbit</label>
                        <input type="text" class="form-control" name="penerbit" value="{{$databuku->penerbit }}">
                    </div>
                    <div class="mb-3">
                        <label>tahun terbit</label>
                        <input type="text" class="form-control" name="tahun_terbit" value="{{$databuku->tahun_terbit}}">
                    </div>
                    <div class="mb-3">
                        <label>stok</label>
                        <input type="text" class="form-control" name="stok" value="{{$databuku->stok}}">
                    </div>
                    <div class="mb-3">
                        <label>cover</label>
                        <input type="text" class="form-control" name="cover" value="{{$databuku->cover}}">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Ubah</button>
                   
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection