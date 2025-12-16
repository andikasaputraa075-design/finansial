@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>edit data barang</center>
                </div>
                <form action="{{route('transaksi.update', $datatransaksi->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                        <div class="mb-1">
                        <label>tanggal transaksi</label>
                        <input type="date" class="form-control" name="tanggal_transaksi" value="{{$datatransaksi->tanggal_transaksi}}" placeholder="tanggal transaksi">
                        @error('tanggal_transaksi')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                    <div class="mb-1">
                        <label>jumlah</label>
                        <input type="text" class="form-control" name="jumlah" value="{{$datatransaksi->jumlah}}" placeholder="jumlah">
                        @error('number')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                        <div class="mb-1">
                        <label>total harga</label>
                        <input type="number" class="form-control" name="total_harga" value="{{$datatransaksi->total_harga}}" placeholder="total harga">
                        @error('total_harga')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                        </div>


                    <div class="mb-1">
                        <label>id produk</label>
                        <select class="form-control" name="id_produk">
                        @foreach($dataproduk as $data)
                            <option value="{{$data->id}}" {{$data->id == $datatransaksi->id_produk ? 'selected' : ''}}>{{$data->nama_produk}}</option>
                         @endforeach
                        </select>

                         <div class="mb-1">
                        <label>id pembeli</label>
                        <select class="form-control" name="id_pembeli">
                        @foreach($datapembeli as $data)
                            <option value="{{$data->id}}" {{$data->id == $datatransaksi->id_pembeli ? 'selected' : ''}}>{{$data->nama_pembeli}}</option>
                         @endforeach
                        </select>
                    
                    <button type="submit" class="btn btn-primary">add</button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection