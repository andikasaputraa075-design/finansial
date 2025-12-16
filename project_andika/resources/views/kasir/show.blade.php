@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>show kasir</center>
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
                        <input type="text" class="form-control" name="telepon" value="{{$datakasir->telepon}}"disabled>
                    </div>

                   <div class="mb-3">
                    <label>menu</label>
                     <input type="text" class="form-control" name="menu" value="{{$datakasir->menu}}" disabled>
                   </div>
                       

                       <div class="mb-3">
                        <label>Tambahkan foto</label>
                   <td><img src="{{ asset('/images/kasir/' . $datakasir->foto)}} " width="100" disabled></td>
                    </div>
                    <div class="mb-1">
                        <label>harga</label>
                        <input type="number" class="form-control" {{$datakasir->harga}} disabled>
                        @error('harga')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                     <div class="mb-1">
                        <label>jumlah</label>
                        <input type="text" class="form-control" name="jumlah" {{$datakasir->jumlah}} disabled>
                        @error('jumlah')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                     <div class="mb-1">
                        <label>total_harga</label>
                        <input type="text" class="form-control" name="total_harga" {{$datakasir->total_harga}} disabled>
                        @error('total_harga')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                                        <center><a href="{{route('kasir.index')}}" class="btn btn-primary">Kembali</a></center>

                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection