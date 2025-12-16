@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>edit data transaksi</center>
                </div>
                <form action="{{route('tb_transaksi.update', $datatb_transaksi->id)}}" method="POST" enctype="multipart/form-data" disabled>
                    @csrf
                    @method('put')
                        <div class="mb-1">
                        <label>id transaksi</label>
                        <input type="number" class="form-control" name="id_transaksi" value="{{$datatb_trandsaksi->id_transaksi}}" placeholder="id transaksi" disabled>
                        @error('id_transaksi')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                        </div>
                   

                    <div class="mb-1">
                        <label>kd customer</label>
                        <select class="form-control" name="id_anggota">
                        @foreach($datatb_customer as $data)
                            <option value="{{$data->id}}" {{$data->id == $datatb_transaksi->tb_customer ? 'selected' : ''}}>{{$data->kd_customer}}</option>
                         @endforeach
                        </select>

                         <div class="mb-1">
                        <label>id petugas</label>
                        <select class="form-control" name="id_petugas">
                        @foreach($datatb_petugas as $data)
                            <option value="{{$data->id}}" {{$data->id == $datatb_transaksi->tb_petugas ? 'selected' : ''}}>{{$data->kd_petugas}}</option>
                         @endforeach
                        </select>

                         <div class="mb-1">
                        <label>kd obat</label>
                        <select class="form-control" name="id_buku">
                        @foreach($databuku as $data)
                            <option value="{{$data->id}}" {{$data->id == $datatb_transaksi->tb_obat ? 'selected' : ''}}>{{$data->kd_obat}}</option>
                         @endforeach
                        </select>

                         <div class="mb-1">
                        <label>jumlah beli</label>
                        <input type="number" class="form-control" name="jumlah_beli" value="{{$datatb_trandsaksi->jumlah_beli}}" placeholder="jumlah beli" disabled>
                        @error('jumlah_beli')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                        </div>

                         <div class="mb-1">
                        <label>total bayar</label>
                        <input type="number" class="form-control" name="total_bayar" value="{{$datatb_trandsaksi->total_bayar}}" placeholder="total bayar" disabled>
                        @error('total_bayar')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                        </div>
                    
                   <tr><td><button type="submit" class="btn btn-primary">Perubahan</button></td></tr>

                    </td>
                   </tr>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection