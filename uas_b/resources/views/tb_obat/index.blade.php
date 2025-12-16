@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <center>Data Obat</center>
                </div>
                <div class="card-body">

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="mb-3 text-end">
                        <a href="{{ route('tb_obat.create') }}" class="btn btn-success">Add Obat</a>
                    </div>

                    <table class="table table-bordered table-hover">
                        <thead class="table-secondary text-center">
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">kd Obat</th>
                                <th scope="col">Nama Obat</th>
                                <th scope="col">Jenis Obat</th>
                                <th scope="col">Bentuk Obat</th>
                                <th scope="col">Harga</th>
                                <th scope="col">kd Suplier</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = 1; @endphp
                            @foreach($datatb_obat as $data)
                                <tr class="text-center">
                                    <th scope="row">{{ $no++ }}</th>
                                    <td>{{ $data->kd_obat }}</td>
                                    <td>{{ $data->nama_obat }}</td>
                                    <td>{{ $data->jenis_obat }}</td>
                                    <td>{{ $data->bentuk_obat }}</td>
                                    <td>{{ $data->harga }}</td>
                                    <td>{{ $data->kd_suplier }}</td>
                                    <td>
                                        <a href="{{ route('tb_obat.show', $data->id) }}" class="btn btn-warning btn-sm mb-1">Show</a>
                                        <a href="{{ route('tb_obat.edit', $data->id) }}" class="btn btn-success btn-sm mb-1">Edit</a>
                                        <form action="{{ route('tb_obat.destroy', $data->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm mb-1" onclick="return confirm('Apakah anda yakin ingin menghapus?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            @if($datatb_obat->isEmpty())
                                <tr>
                                    <td colspan="8" class="text-center text-muted">Data Obat Kosong</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
