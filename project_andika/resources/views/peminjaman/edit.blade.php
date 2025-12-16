@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>edit data peminjaman</center>
                </div>
                <form action="{{route('peminjaman.update', $datapeminjaman->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                        <div class="mb-1">
                        <label>id anggota</label>
                        <input type="number" class="form-control" name="id_anggota" value="{{$datapeminjaman->id_anggota}}" placeholder="id anggota">
                        @error('id_anggota')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                        <div class="mb-1">
                        <label>id petugas</label>
                        <input type="number" class="form-control" name="id_petugas" value="{{$datapeminjaman->id_petugas}}" placeholder="id petugas">
                        @error('id_petugas')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                        <div class="mb-1">
                        <label>id buku</label>
                        <input type="number" class="form-control" name="id_buku" value="{{$datapeminjaman->id_buku}}" placeholder="id buku">
                        @error('id_buku')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                    <div class="mb-1">
                        <label>jumlah</label>
                        <input type="text" class="form-control" name="jumlah" value="{{$datapeminjaman->jumlah}}" placeholder="jumlah">
                        @error('number')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>

                        <div class="mb-1">
                        <label>tanggal pinjam</label>
                        <input type="date" class="form-control" name="tanggal_pinjam" value="{{$datapeminjaman->tanggal_pinjam}}" placeholder="tanggal_pinjam">
                        @error('tanggal_pinjam')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                        </div>

                        <div class="mb-1">
                        <label>tanggal kembali</label>
                        <input type="date" class="form-control" name="tanggal_pembeli" value="{{$datapeminjaman->tanggal_pembeli}}" placeholder="tanggal_pinjam">
                        @error('tanggal_pembeli')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                        </div>


                    <div class="mb-1">
                        <label>id anggota</label>
                        <select class="form-control" name="id_anggota">
                        @foreach($dataanggota as $data)
                            <option value="{{$data->id}}" {{$data->id == $datapeminjaman->id_anggota ? 'selected' : ''}}>{{$data->nama_anggota}}</option>
                         @endforeach
                        </select>

                         <div class="mb-1">
                        <label>id petugas</label>
                        <select class="form-control" name="id_petugas">
                        @foreach($datapetugas as $data)
                            <option value="{{$data->id}}" {{$data->id == $datapeminjaman->id_petugas ? 'selected' : ''}}>{{$data->nama_petugas}}</option>
                         @endforeach
                        </select>

                         <div class="mb-1">
                        <label>id buku</label>
                        <select class="form-control" name="id_buku">
                        @foreach($databuku as $data)
                            <option value="{{$data->id}}" {{$data->id == $datapeminjaman->id_buku ? 'selected' : ''}}>{{$data->kode_buku}}</option>
                         @endforeach
                        </select>
                    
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