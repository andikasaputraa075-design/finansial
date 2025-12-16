@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>tambahkan petugas</center>
                </div>
                <form action="{{route('petugas.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-1">
                        <label>nama petugas</label>
                        <input type="text" class="form-control" name="nama_petugas" placeholder="nama_petugas">
                        @error('nama_petugas')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                    <div class="mb-1">
                        <label>username</label>
                        <input type="text" class="form-control" name="username" placeholder="username">
                        @error('username')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                    <div class="mb-1">
                        <label>password</label>
                        <input type="number" class="form-control" name="password" placeholder="password">
                        @error('password')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                    <div class="mb-1">
                        <label>email</label>
                        <input type="email" class="form-control" name="email" placeholder="email">
                        @error('email')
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