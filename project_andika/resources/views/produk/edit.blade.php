@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>edit produk</center>
                </div>
                <form action="{{route('produk.update', $dataproduk->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-3">
                        <label>nama produk</label>
                        <input type="text" class="form-control" name="nama_produk" value="{{$dataproduk->nama_produk}}">
                    </div>


                    <div class="mb-3">
                        <label>harga</label>
                        <input type="text" class="form-control" name="harga" value="{{$dataproduk->harga}}">
                    </div>

                
                    <div class="mb-3">
                        <label>stok</label>
                        <input type="number" class="form-control" name="stok" value="{{$dataproduk->stok}}">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Ubah</button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection