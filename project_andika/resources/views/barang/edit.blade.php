@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>edit data barang</center>
                </div>
                <form action="{{route('barang.update', $databarang->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                        <div class="mb-1">
                        <label>nama barang</label>
                        <input type="text" class="form-control" name="nama_barang" value="{{$databarang->nama_barang}}" placeholder="nama barang">
                        @error('nama_barang')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                    <div class="mb-1">
                        <label>harga</label>
                        <input type="text" class="form-control" name="harga" value="{{$databarang->harga}}" placeholder="harga barang">
                        @error('harga')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                        <div class="mb-1">
                        <label>stok</label>
                        <input type="text" class="form-control" name="stok" value="{{$databarang->stok}}" placeholder="stok">
                        @error('stok')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                        </div>


                    <div class="mb-1">
                        <label>id suplier</label>
                        <select class="form-control" name="id_suplier">
                        @foreach($datasuplier as $data)
                            <option value="{{$data->id}}" {{$data->id == $databarang->id_suplier ? 'selected' : ''}}>{{$data->nama_suplier}}</option>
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