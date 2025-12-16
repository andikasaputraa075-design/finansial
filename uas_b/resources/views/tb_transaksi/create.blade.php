@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>Add data transaksi</center>
                </div>
               {{-- Debug semua inputan yang dikirim --}}

                <form action="{{route('tb_transaksi.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-1">
                        <label>id transaksi</label>
                        <input type="text" class="form-control" name="id_transaksi" placeholder="id transaksi">
                        @error('id_transaksi')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                    <div class="mb-1">
                        <label>tanggal transaksi</label>
                        <input type="date" class="form-control" name="tanggal_transaksi" placeholder="tanggal transaksi">
                        @error('tanggal_transaksi')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                    <div class="mb-1">
                        <label>kd petugas</label>
                        <select name="kd_petugas" class="form-control">
                            <option value="">-- Pilih --</option>
                        @foreach($datatb_petugas as $data)
                            <option value="{{ $data->id }}">{{$data->nama_petugas}}</option>
                        @endforeach
                    </select>
                        </div>

                    <div class="mb-1">
                        <label>kd customer</label>
                        <select name="kd_customer" class="form-control">
                            <option value="">-- Pilih --</option>
                        @foreach($datatb_customer as $data)
                            <option value="{{ $data->id }}">{{$data->nama}}</option>
                        @endforeach
                    </select>
                        </div>

                    <div class="mb-1">
                        <label>kd obat</label>
                        <select name="kd_obat" class="form-control">
                            <option value="">-- Pilih --</option>
                        @foreach($datatb_obat as $data)
                            <option value="{{ $data->id }}">{{$data->nama_obat}}</option>
                        @endforeach
                    </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah beli</label>
                            <input type="text" class="form-control" name="jumlah_beli" placeholder="Masukkan Jumlah beli" value="{{('jumlah_beli') }}">
                            @error('jumlah_beli')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">total bayar</label>
                            <input type="text" class="form-control" name="total_bayar" placeholder="Masukkan Jumlah total bayar" value="{{('total_bayar') }}">
                            @error('total_bayar')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    

                    <button type="submit" class="btn btn-primary">add</button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection