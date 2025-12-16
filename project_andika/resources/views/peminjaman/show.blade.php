@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>show Data peminjaman</center>
                </div>
                <form action="{{route('peminjaman.show', $datapeminjaman->id)}}" method="transaksi" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-1">
                        <label>id anggota</label>
                        <input type="number" class="form-control" name="id_anggota" value="{{$datapeminjaman->id_anggota}}" disabled>
                    </div>
                    <div class="mb-1">
                        <label>id petugas</label>
                        <input type="number" class="form-control" name="id_petugas" value="{{$datapeminjaman->id_petugas}}" disabled>
                    </div>
                    <div class="mb-1">
                        <label>id buku</label>
                        <input type="number" class="form-control" name="id_buku" value="{{$datapeminjaman->id_buku}}" disabled>
                    </div>
                    <div class="mb-1">
                        <label>jumlah</label>
                        <input type="number" class="form-control" name="jumlah" value="{{$datapeminjaman->jumlah}}" disabled>
                    </div>
                     <div class="mb-1">
                        <label>tanggal pinjam</label>
                        <input type="date" class="form-control" name="tanggal_pinjam" value="{{$datapeminjaman->tanggal_pinjam}}" disabled>
                    </div>
                     <div class="mb-1">
                        <label>tanggal kembali</label>
                        <input type="date" class="form-control" name="tanggal_kembali" value="{{$datapeminjaman->tanggal_kembali}}" disabled>
                     </div>
                    
                    <a href="{{route('peminjaman.index')}}" class="btn btn-primary">back</a>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection