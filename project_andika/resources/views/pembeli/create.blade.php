@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>Add pembeli</center>
                </div>
                <form action="{{route('pembeli.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-1">
                        <label>nama pembeli</label>
                        <input type="text" class="form-control" name="nama_pembeli" placeholder="nama_pembeli">
                        @error('nama_pembeli')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                    <div class="mb-1">
                        <label>alamat</label>
                        <input type="text" class="form-control" name="alamat" placeholder="alamat">
                        @error('alamat')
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