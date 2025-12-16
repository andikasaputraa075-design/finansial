@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>show Data produk</center>
                </div>
                <form action="{{route('produk.show', $dataproduk->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-1">
                        <label>nama produk :</label>
                        <input type="text" class="form-control" name="nama_produk" value="{{$dataproduk->nama_produk}}" disabled>
                    </div>
                    <div class="mb-1">
                        <label>harga :</label>
                        <input type="text" class="form-control" name="harga" value="{{$dataproduk->harga}}" disabled>
                    </div>

                    <div class="mb-1">
                        <label>stok</label>
                        <input type="number" class="form-control" name="stok" value="{{$dataproduk->stok}}" disabled>
                    </div>

                     
                    
                    
                    <center><a href="{{route('produk.index')}}" class="btn btn-primary">Kembali</a></center>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection