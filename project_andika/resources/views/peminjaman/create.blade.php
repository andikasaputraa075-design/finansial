@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>create peminjaman</center>
                </div>
                <form action="{{route('peminjaman.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-1">
                        <label>Jumlah</label>
                        <input type="number" class="form-control" name="jumlah" placeholder="jumlah">
                        @error('jumlah')
                        <small style="color: red;">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-1">
                        <label>tanggal_pinjam</label>
                        <input type="date" class="form-control" name="tanggal_pinjam" placeholder="tanggal_pinjam">
                        @error('tanggal_pinjam')
                        <small style="color: red;">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-1">
                        <label>tanggal_kembali</label>
                        <input type="date" class="form-control" name="tanggal_pembeli" placeholder="total harga">
                        @error('tanggal_pembeli')
                        <small style="color: red;">{{ $message }}</small>
                        @enderror
                    </div>





                    <div class="mb-1">
                        <label>Anggota</label>
                        <select name="id_anggota" class="form-control">
                            <option value="">-- Pilih --</option>
                            @foreach($anggota as $data)
                            <option value="{{ $data->id }}">{{$data->nama_anggota}}</option>
                            @endforeach
                        </select>
                        @error('id_anggota')
                        <small style="color : red"> {{ $message }}</small>
                        @enderror
                    </div>

                        <div class="mb-1">
                            <label>Petugas</label>
                            <select name="id_petugas" class="form-control">
                                <option value="">-- Pilih --</option>
                                @foreach($petugas as $data)
                                <option value="{{ $data->id }}">{{$data->nama_petugas}}</option>
                                @endforeach
                                 </select>
                        </div>
                        <div class="mb-1">
                        <label>nama buku</label>
                        <input type="text" class="form-control" name="kode_buku" placeholder="kode_buku">
                        @error('kode_buku')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror


                       


                    <button type="submit" class="btn btn-primary">add</button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection