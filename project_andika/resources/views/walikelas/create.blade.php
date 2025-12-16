@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>Add walikelas</center>
                </div>
                <form action="{{route('walikelas.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-1">
                        <label>nama walikelas</label>
                        <input type="text" class="form-control" name="nama_walikelas" placeholder="nama_walikelas">
                        @error('nama_walikelas')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                    <div class="mb-1">
                        <label>Jenis kelamin</label><br>
                        {{-- <input type="text" class="form-control" name="jenis_kelamin" placeholder="jenis_kelamin"> --}}
                        <input type="radio"  name="jenis_kelamin" value="Laki-laki">Laki-laki
                        <input type="radio"  name="jenis_kelamin" value="Perempuan">Perempuan

                        @error('jenis_kelamin')
                          <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                    
                       <div class="mb-1">
                        <label>foto</label>
                        <input type="file" class="form-control" name="foto" placeholder="foto">
                        @error('foto')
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