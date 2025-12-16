@extends('layouts.app')

@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-header">
          <center>Data barang</center>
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

        <a href="{{ route('barang.create')}}" class="btn btn-primary">add</a>
        <table class="table">
          <thead>
            <tr>
              <th scope="col">id</th>
              <th scope="col">nama barang</th>
              <th scope="col">harga</th>
              <th scope="col">stok</th>
              <th scope="col">id suplier</th>
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>

            @php $no =1; @endphp
            @foreach($databarang as $data)
            <tr>
              <th scope="row">{{$no++}}</th>
              <td>{{$data->nama_barang}}</td>
              <td>{{$data->harga}}</td>
              <td>{{$data->stok}}</td>
              <td>{{$data->suplier->nama_suplier}}</td>
              <td>
                <a href="{{route('barang.edit', $data->id)}}" class="btn btn-success">edit</a>
                <a href="{{route('barang.show', $data->id)}}" class="btn btn-warning">show</a>
                <form action="{{ route('barang.destroy', $data->id)}}" method="POST" class="d-inline">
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