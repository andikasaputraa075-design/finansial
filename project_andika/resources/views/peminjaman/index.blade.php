@extends('layouts.app')

@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <center>Data peminjaman</center>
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

        <a href="{{ route('peminjaman.create')}}" class="btn btn-primary">add</a>
        <table class="table">
          <thead>
            <tr>

              <th scope="col">ID</th>
              <th scope="col">Jumlah</th>
              <th scope="col">tanggal pinjam </th>
              <th scope="col">tanggal kembali</th>
              <th scope="col">nama angota</th>
              <th scope="col">nama petugas</th>
              <th>nama Buku</th>
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>

            @php $no =1; @endphp
            @foreach($datapeminjaman as $data)
            <tr>
              <th scope="row">{{$no++}}</th>
             
              <td>{{$data->jumlah}}</td>
              <td>{{$data->tanggal_pinjam}}</td>
              <td>{{$data->tanggal_pembeli}}</td>
              <td>{{$data->anggota->nama_anggota}}</td>
              <td>{{$data->petugas->nama_petugas}}</td>
              <td>{{$data->buku->judul}}</td>
              <td>
                
                <a href="{{route('peminjaman.edit', $data->id)}}" class="btn btn-success">edit</a>
                <a href="{{route('peminjaman.show', $data->id)}}" class="btn btn-warning">show</a>
                <form action="{{ route('peminjaman.destroy', $data->id)}}" method="POST" class="d-inline">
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





