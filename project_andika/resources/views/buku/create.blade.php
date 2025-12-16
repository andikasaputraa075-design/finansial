@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <center>Add buku</center>
                </div>
                <form action="{{route('buku.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-1">
                        <label>kode buku</label>
                        <input type="text" class="form-control" name="kode_buku" placeholder="kode_buku">
                        @error('kode_buku')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                    <div class="mb-1">
                        <label>judul</label>
                        <input type="text" class="form-control" name="judul" placeholder="judul">
                        @error('judul')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                    <div class="mb-1">
                        <label>pengarang</label>
                        <input type="text" class="form-control" name="pengarang" placeholder="pengarang">
                        @error('pengarang')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                    <div class="mb-1">
                        <label>penerbit</label>
                        <input type="text" class="form-control" name="penerbit" placeholder="penerbit">
                        @error('penerbit')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                    <div class="mb-1">
                        <label>tahun penerbit</label>
                        <input type="date" class="form-control" name="tahun_terbit" placeholder="tahun_terbit">
                        @error('tahun_terbit')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                    <div class="mb-1">
                        <label>stok</label>
                        <input type="number" class="form-control" name="stok" placeholder="stok">
                        @error('stok')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                    <div class="mb-1">
                        <label>cover</label>
                        <input type="file" class="form-control" name="cover" placeholder="cover">
                        @error('cover')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                    
                    
                    <button type="submit" class="btn btn-primary">add</button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection