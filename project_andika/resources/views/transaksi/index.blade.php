@extends('layouts.app')

@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-header">
          <center>Data transaksi</center>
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

        <a href="{{ route('transaksi.create')}}" class="btn btn-primary">add</a>
        <table class="table">
          <thead>
            <tr>
              <th scope="col">id</th>
              <th scope="col">tanggal transaksi</th>
              <th scope="col">jumlah</th>
              <th scope="col">total harga</th>
              <th scope="col">id produk</th>
              <th scope="col">id pembeli</th>
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>

            @php $no =1; @endphp
            @foreach($datatransaksi as $data)
            <tr>
              <th scope="row">{{$no++}}</th>
              <td>{{$data->tanggal_transaksi}}</td>
              <td>{{$data->jumlah}}</td>
              <td>{{$data->total_harga}}</td>
              <td>{{$data->produk->nama_produk}}</td>
              <td>{{$data->pembeli->nama_pembeli}}</td>
              <td>
                <a href="{{route('transaksi.edit', $data->id)}}" class="btn btn-success">edit</a>
                <a href="{{route('transaksi.show', $data->id)}}" class="btn btn-warning">show</a>
                <form action="{{ route('transaksi.destroy', $data->id)}}" method="POST" class="d-inline">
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





