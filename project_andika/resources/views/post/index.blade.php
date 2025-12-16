@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Data Post</div>
                <div class="card-body">

                  @if(session('success'))
                  <p class="alert alert-success ">
                    {{session('success')}}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-labels="close" style="float: right;"></button>
                  </p>
                  </div>
                  @endif
                  
                    <a href="{{ route('post.create')}}" class="btn btn-primary">add</a>
                    <table class="table">
  <thead>
    <tr>
      <th scope="col">id</th>
      <th scope="col">title</th>
      <th scope="col">conten</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>

    @php $no =1; @endphp
    @foreach($datapost as $data)
        
    
    <tr>
      <th scope="row">{{$no++}}</th>
      <td>{{$data->title}}</td> 
      <td>{{$data->content}}</td>
      
      <td><a href="{{route('post.edit', $data->id)}}" class="btn btn-success">edit</a>
      <a href="{{route('post.show', $data->id)}}" class="btn btn-warning">show</a>
        <form action="{{ route('post.destroy', $data->id)}}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger" onclick="return confirm('apakah anda yakin')">delete</button>
    </form>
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
