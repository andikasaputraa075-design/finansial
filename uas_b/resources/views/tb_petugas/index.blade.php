@extends('layouts.app')

@section('content')
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm border-primary">
                <div class="card-header bg-primary text-white">
                    <center><h5>Data Petugas</h5></center>
                </div>
                <div class="card-body">

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="mb-3">
                        <a href="{{ route('tb_petugas.create') }}" class="btn btn-primary">Tambah Petugas</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-primary text-center">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">KD Petugas</th>
                                    <th scope="col">Nama Petugas</th>
                                    <th scope="col">No Telepon</th>
                                    <th scope="col">Jenis Kelamin</th>
                                    <th scope="col">Alamat</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @foreach($datatb_petugas as $data)
                                    <tr>
                                        <th scope="row" class="text-center">{{ $no++ }}</th>
                                        <td>{{ $data->kd_petugas }}</td>
                                        <td>{{ $data->nama_petugas }}</td>
                                        <td>{{ $data->no_telepon }}</td>
                                        <td>{{ $data->jenis_kelamin }}</td>
                                        <td>{{ $data->alamat }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('tb_petugas.edit', $data->id) }}" class="btn btn-success btn-sm">Edit</a>
                                            <a href="{{ route('tb_petugas.show', $data->id) }}" class="btn btn-warning btn-sm">Show</a>
                                            <form action="{{ route('tb_petugas.destroy', $data->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah anda yakin?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                @if($datatb_petugas->isEmpty())
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">Belum ada data petugas.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
