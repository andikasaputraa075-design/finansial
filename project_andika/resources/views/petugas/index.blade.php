@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"><center>Data petugas</center></div>
                <div class="card-body">

                  @if(session('success'))
                  <p class="alert alert-success ">
                    {{session('success')}}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-labels="close" style="float: right;"></button>
                  </p>
                  </div>
                  @endif
                  
                    <a href="{{ route('petugas.create') }}" class="btn btn-primary">add</a>
                    <table class="table">
  <thead>
    <tr>
      <th scope="col">id</th>

      <th scope="col">nama petugas</th>
      <th scope="col">username</th>
      <th scope="col">email</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>

    @php $no =1; @endphp
    @foreach($datapetugas as $data)
        
    
    <tr>
      <th scope="row">{{$no++}}</th>
      <td>{{$data->nama_petugas}}</td>
      <td>{{$data->username}}</td> 
      <td>{{$data->email}}</td>
      
      <td>
        <a href="{{route('petugas.edit', $data->id)}}" class="btn btn-success">edit</a>
      <a href="{{route('petugas.show', $data->id)}}" class="btn btn-warning">show</a>
        <form action="{{ route('petugas.destroy', $data->id)}}" method="POST" class="d-inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger" onclick="return confirm('apakah anda yakin')">delete</button>
        
    </form>
    </td>
  </tr>
</tr>


    @endforeach
  </tbody>
</table>      
</div>
</div>
</div>
</div>
</div>
@endsection
