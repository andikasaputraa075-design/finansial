@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Data Supplier</h4>
                </div>
                <div class="card-body">

                    <!-- Alert Success -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Tombol Add Supplier -->
                    <a href="{{ route('tb_suplier.create') }}" class="btn btn-primary mb-3">
                        <i class="bi bi-plus-circle"></i> Add Supplier
                    </a>

                    <!-- Table Supplier -->
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>KD Supplier</th>
                                <th>Nama Supplier</th>
                                <th>No Telepon</th>
                                <th>Nama Obat</th>
                                <th>Data obat</th>
                                <th>Jumlah</th>
                                <th>Alamat Supplier</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = 1; @endphp
                            
                            @forelse($datatb_suplier as $data)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>{{ $data->kd_suplier }}</td>
                                    <td>{{ $data->nama_suplier }}</td>
                                    <td>{{ $data->no_telepon }}</td>
                                    <td>{{ $data->nama_obat }}</td>
                                    <td>{{ $data->jumlah }}</td>
                                    <td>{{ $data->alamat_suplier }}</td>
                                    <td>
                                        <a href="{{ route('tb_suplier.edit', $data->id) }}" class="btn btn-success btn-sm">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <a href="{{ route('tb_suplier.show', $data->id) }}" class="btn btn-warning btn-sm">
                                            <i class="bi bi-eye"></i> Show
                                        </a>
                                        <form action="{{ route('tb_suplier.destroy', $data->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">Data supplier belum tersedia</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
