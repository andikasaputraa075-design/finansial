@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>Add kasir</center>
                </div>
                <form action="{{route('kasir.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-1">
                        <label>nama pemesan</label>
                        <input type="text" class="form-control" name="nama_pemesanan" placeholder="nama_pemesanan">
                        @error('nama_pemesanan')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                    <div class="mb-1">
                        <label>telepon</label>
                        <input type="number" class="form-control" name="telepon" placeholder="telepon">
                        @error('telepon')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                    <div class="mb-1">
                        <label>menu</label>
                        <select name="menu" id="" class="form-control">

                         <option value="">-- menu --</option>
                         <option value="nasi goreng">nasi goreng</option>
                         <option value="mie goreng">mie goreng</option>
                         <option value="ayam goreng">ayam goreng</option></select>
                        
                    
                        @error('menu')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                     <div class="mb-1">
                        <label>foto</label>
                        <input type="file" class="form-control" name="foto" placeholder="title">
                        @error('foto')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                   
                     <div class="mb-1">
                        <label>harga</label>
                        <input type="number" class="form-control" name="harga" placeholder="harga" step="0.01" required>
                        @error('harga')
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
                        <label>total_harga</label>
                        <input type="number" class="form-control" name="total_harga" placeholder="total_harga">
                        @error('total_harga')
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