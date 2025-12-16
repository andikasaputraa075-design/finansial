@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>Add datatransaksi</center>
                </div>
                <form action="{{route('transaksi.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-1">
                        <label>tanggal transaksi</label>
                        <input type="date" class="form-control" name="tanggal_transaksi" placeholder="tanggal transaksi">
                        @error('tanggal_transaksi')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                    <div class="mb-1">
                        <label>jumlah</label>
                        <input type="number" class="form-control" name="jumlah" placeholder="jumlah">
                        @error('jumlah')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                    <div class="mb-1">
                        <label>total harga</label>
                        <input type="text" class="form-control" name="total_harga" placeholder="total harga">
                        @error('total_harga')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>



                    

                    <div class="mb-1">
                        <label>id produk</label>
                        <select name="id_produk" class="form-control">
                            <option value="">-- Pilih --</option>
                        @foreach($produk as $data)
                            <option value="{{ $data->id }}">{{$data->nama_produk}}</option>
                            @endforeach
                               </select>
                            @error('id_produk')
                            <small style="color : red"> {{ $message }}</small>
                            @enderror
                            <div class="mb-1">
                        <label>id pembeli</label>
                        <select name="id_pembeli" class="form-control">
                            <option value="">-- Pilih --</option>
                        @foreach($pembeli as $data)
                            <option value="{{ $data->id }}">{{$data->nama_pembeli}}</option>
                            @endforeach
                   
                        </div>

                        
                    </select>
                        </div>
                    

                    <button type="submit" class="btn btn-primary">add</button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection