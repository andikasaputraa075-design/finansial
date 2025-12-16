@extends('layouts.app')

@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-10">
      <div class="card">
        <div class="card-header">
          <center>Data Buku</center>
        </div>
        <div class="card-body">

          @if(session('success'))
          <p class="alert alert-success ">
            {{session('success')}}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-labels="close"
              style="float: right;"></button>
          </p>
        </div>
        @endif

        <a href="{{ route('buku.create') }}" class="btn btn-primary">add</a>
        <table class="table">
          <thead>
            <tr>
              <th scope="col">id</th>
              <th scope="col">kode buku</th>
              <th scope="col">judul</th>
              <th scope="col">pengarang</th>
              <th scope="col">penerbit</th>
              <th scope="col">tahun_terbit</th>
              <th scope="col">stok</th>
              <th scope="col">cover</th>
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>

            @php $no =1; @endphp
            @foreach($databuku as $data)


            <tr>
              <th scope="row">{{$no++}}</th>
              <td>{{$data->kode_buku}}</td>
              <td>{{$data->judul}}</td>
              <td>{{$data->pengarang}}</td>
              <td>{{$data->penerbit}}</td>
              <td>{{$data->tahun_terbit}}</td>
              <td>{{$data->stok}}</td>
                    <td><img src="{{ asset('/images/buku/' . $data->cover)}} " width="100" ></td>

              <td>
                <a href="{{route('buku.edit', $data->id)}}" class="btn btn-success" >edit</a>
              </td>
              <td>
                <a href="{{route('buku.show', $data->id)}}" class="btn btn-warning">show</a>
              </td>
               <td>
               <form action="{{ route('buku.destroy', $data->id)}}" method="POST" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger"
                    onclick="return confirm('apakah anda yakin')">delete</button>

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