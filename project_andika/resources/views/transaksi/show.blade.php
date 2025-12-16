@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>show Data Transaksi</center>
                </div>
                <form action="{{route('transaksi.show', $datatransaksi->id)}}" method="transaksi" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-1">
                        <label>tanggal transaksi</label>
                        <input type="date" class="form-control" name="tanggal_transaksi" value="{{$datatransaksi->tanggal_transaksi}}" disabled>
                    </div>
                    <div class="mb-1">
                        <label>jumlah</label>
                        <input type="number" class="form-control" name="jumlah" value="{{$datatransaksi->jumlah}}" disabled>
                    </div>
                     <div class="mb-1">
                        <label>total harga</label>
                        <input type="text" class="form-control" name="total_harga" value="{{$datatransaksi->total_harga}}" disabled>
                    </div>
                     <div class="mb-1">
                        <label>nama produk</label>
                        <input type="text" class="form-control" name="id_produk" value="{{$datatransaksi->id_produk}}" disabled>
                    </div>
                     <div class="mb-1">
                        <label>nama pembeli</label>
                        <input type="text" class="form-control" name="id_pembeli" value="{{$datatransaksi->id_pembeli}}" disabled>
                    </div>
                    
                    <a href="{{route('transaksi.index')}}" class="btn btn-primary">back</a>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection