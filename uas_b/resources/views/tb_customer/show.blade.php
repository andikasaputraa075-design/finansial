@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <center>Detail Customer</center>
                </div>
                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label">Kode Customer</label>
                        <input type="text" class="form-control" value="{{ $datatb_customer->kd_customer }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control" value="{{ $datatb_customer->nama }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <input type="text" class="form-control" value="{{ $datatb_customer->alamat }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No Telepon</label>
                        <input type="text" class="form-control" value="{{ $datatb_customer->no_telepon }}" disabled>
                    </div>

                    <div class="text-center">
                        <a href="{{ route('tb_customer.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>

                </div> <!-- card-body -->
            </div> <!-- card -->
        </div> <!-- col-md-7 -->
    </div> <!-- row -->
</div> <!-- container -->
@endsection
