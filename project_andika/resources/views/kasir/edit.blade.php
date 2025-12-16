@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>edit kasir</center>
                </div>
                <form action="{{route('kasir.update', $datakasir->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-3">
                        <label>nama pemesan</label>
                        <input type="text" class="form-control" name="nama_pemesanan" value="{{$datakasir->nama_pemesanan}}">
                    </div>
                    <div class="mb-3">
                        <label>telepon</label>
                        <input type="text" class="form-control" name="telepon" value="{{$datakasir->telepon}}">
                    </div>

                   <div class="mb-1">
                        <label>menu</label>
                        <select class="form-control" name="menu" value="{{$datakasir->menu}}">
                         <option value="">-- menu --</option>
                         <option value="nasi goreng">nasi goreng</option>
                         <option value="mie goreng">mie goreng</option>
                         <option value="ayam goreng">ayam goreng</option>
                        </select>
                    
                        @error('menu')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                       

                        <div class="mb-3">
                        <label>Tambahkan Foto :</label>
                        <img src="{{ asset('/images/kasir/' . $datakasir->foto)}} " width="100" >
                        <input type="file" class="form-control" name="foto" value="{{$datakasir->foto}}">
                    </div>

                    <div class="mb-1">
                        <label>harga</label>
                        <input type="number" class="form-control" name="harga" {{$datakasir->harga}} >
                        @error('harga')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                     <div class="mb-1">
                        <label>jumlah</label>
                        <input type="text" class="form-control" name="jumlah" {{$datakasir->jumlah}}>
                        @error('jumlah')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                     <div class="mb-1">
                        <label>total harga</label>
                        <input type="number" class="form-control" name="total_harga" {{$datakasir->total_harga}}>
                        @error('total_harga')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection