@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-11">
            <div class="card">
                <div class="card-header"><center>Data kasir</center></div>
                <div class="card-body">

                  @if(session('success'))
                  <p class="alert alert-success ">
                    {{session('success')}}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-labels="close" style="float: right;"></button>
                  </p>
                  </div>
                  @endif
                  
                    <a href="{{ route('kasir.create') }}" class="btn btn-primary">add</a>
                    <table class="table">
  <thead>
    <tr>
      <th scope="col">id</th>
      <th scope="col">nama pemesan</th>
      <th scope="col">telepon</th>
      <th scope="col">menu</th>
      <th scope="col">foto</th>
      <th scope="col">harga</th>
      <th scope="col">jumlah</th>
      <th scope="col">total harga</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>

    @php $no =1; @endphp
    @foreach($datakasir as $data)
        
    
    <tr>
      <th scope="row">{{$no++}}</th>
      <td>{{$data->nama_pemesanan}}</td> 
      <td>{{$data->telepon}}</td> 
      <td>{{$data->menu}}</td> 
      <td><img src="{{ asset('/images/kasir/' . $data->foto)}} " width="100" ></td>

      <td>Rp.{{number_format($data->harga)}}</td> 
      <td>{{$data->jumlah}}</td>
      <td>Rp.{{number_format($data->total_harga)}}</td>
      
      <td>
        <a href="{{route('kasir.edit', $data->id)}}" class="btn btn-success">edit</a>
      <a href="{{route('kasir.show', $data->id)}}" class="btn btn-warning">show</a>
        <form action="{{ route('kasir.destroy', $data->id)}}" method="POST" class="d-inline">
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
