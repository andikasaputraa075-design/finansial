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

        <a href="{{ route('tb_transaksi.create')}}" class="btn btn-primary">add</a>
        <table class="table">
          <thead>
            <tr>

              <th scope="col">Id transaksi</th>
              <th scope="col">tanggal transaksi</th>
              <th scope="col">kd customer</th>
              <th scope="col">kd petugas</th>
              <th scope="col">kd obat</th>
              <th scope="col">jumlah</th>
              <th scope="col">total bayar</th>
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>

            @php $no =1; @endphp
            @foreach($datatb_transaksi as $data)
            <tr>
              <th scope="row">{{$no++}}</th>
             
              <td>{{$data->id_transaksi}}</td>
              <td>{{$data->tanggal_transaksi}}</td>
              <td>{{$data->tb_customer->kd_customer}}</td>
              <td>{{$data->tb_petugas->kd_petugas}}</td>
              <td>{{$data->tb_obat->kd_obat}}</td>
              <td>{{$data->jumlah_beli}}</td>
              <td>{{$data->total_bayar}}</td>


              
              <td>
                
                <a href="{{route('tb_transaksi.edit', $data->id)}}" class="btn btn-success">edit</a>
                <a href="{{route('tb_transaksi.show', $data->id)}}" class="btn btn-warning">show</a>
                <form action="{{ route('tb_transaksi.destroy', $data->id)}}" method="POST" class="d-inline">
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





