@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>Add data kelas</center>
                </div>
                <form action="{{route('kelas.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-1">
                        <label>nama kelas</label>
                        <input type="text" class="form-control" name="nama_kelas" placeholder="nama lengkap">
                        @error('nama_kelas')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                    <div class="mb-1">
                        <label>nama walikelas</label>
                        <select name="id_walikelas" class="form-control">
                            <option value="">-- Pilih --</option>
                        @foreach($datawalikelas as $data)
                            <option value="{{ $data->id }}">{{$data->nama_walikelas}}</option>
                        @endforeach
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