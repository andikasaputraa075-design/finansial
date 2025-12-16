@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"> <center>Data Walikelas</center></div>
                <div class="card-body">

                  @if(session('success'))
                  <p class="alert alert-success ">
                    {{session('success')}}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-labels="close" style="float: right;"></button>
                  </p>
                  </div>
                  @endif
                  
                   <center><a href="{{route('walikelas.create')}}" class="btn btn-primary">+ Tambahkan</a>
                    <table class="table"></center>
  <thead>
    <tr>
      <th scope="col">id</th>
      <th scope="col">nama walikelas</th>
      <th scope="col">jenis kelamin</th>
      <th scope="col">Foto</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>

    @php $no =1; @endphp
    @foreach($walikelas as $kelas)
        
    
    <tr>
      <th scope="row">{{$no++}}</th>
      <td>{{$kelas->nama_walikelas}}</td> 
      <td>{{$kelas->jenis_kelamin}}</td>
      <td><img src="{{ asset('/images/walikelas/' . $kelas->foto)}} " width="100" ></td>
      
      <td>
        <a href="{{route('walikelas.edit', $kelas->id)}}" class="btn btn-success">edit</a>
      <a href="{{route('walikelas.show', $kelas->id)}}" class="btn btn-warning">show</a>

        <form action="{{ route('walikelas.destroy', $kelas->id)}}" method="POST" class="d-inline">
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
