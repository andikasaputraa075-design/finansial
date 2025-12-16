@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>edit data kelas</center>
                </div>
                <form action="{{route('kelas.update', $datakelas->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-1">
                        <label>nama kelas</label>
                        <input type="text" class="form-control" name="nama_kelas" value="{{$datakelas->nama_kelas}}">
                        @error('nama_kelas')
                        <small style= "color: red;">{{ $message }}</small>
                         @enderror
                    </div>  

                    <div class="mb-1">
                        <label>id walikelas</label>
                        <select class="form-control" name="id_walikelas">
                        @foreach($datawalikelas as $data)
                            <option value="{{$data->id}}" {{$data->id == $datakelas->id_walikelas ? 'selected' : ''}}>{{$data->nama_walikelas}}</option>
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