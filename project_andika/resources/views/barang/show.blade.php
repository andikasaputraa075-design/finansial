@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>show Barang</center>
                </div>
                <form action="{{route('barang.show', $databarang->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-1">
                        <label>nama_barang</label>
                        <input type="text" class="form-control" name="nama_barang" value="{{$databarang->nama_barang}}" disabled>
                    </div>

                         <div class="mb-1">
                        <label>harga</label>
                        <input type="text" class="form-control" name="harga" value="{{$databarang->harga}}" disabled>
                    </div>

                    <div class="mb-1">
                        <label>stok</label>
                        <input type="text" class="form-control" name="stok" value="{{$databarang->stok}}" disabled>
                    </div>

                      

                    <div class="mb-1">
                        <label>id_suplier</label>
                        <input type="text" class="form-control" name="id_suplier" value="{{$databarang->Suplier->nama_suplier}}" disabled>
                    </div>
                    
                    
                    <a href="{{route('barang.show')}}" class="btn btn-primary">back</a>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection