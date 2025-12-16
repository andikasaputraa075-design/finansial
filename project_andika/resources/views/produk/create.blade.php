@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>Add produk</center>
                </div>
                <form action="{{route('produk.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-1">
                        <label>nama produk</label>
                        <input type="text" class="form-control" name="nama_produk" placeholder="nama_produk">
                        @error('nama_produk')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                    <div class="mb-1">
                        <label>harga</label>
                        <input type="text" class="form-control" name="harga" placeholder="harga">
                        @error('harga')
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
                    
                    
                    <button type="submit" class="btn btn-primary">add</button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection