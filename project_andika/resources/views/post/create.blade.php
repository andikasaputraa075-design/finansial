@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>Add Data Post</center>
                </div>
                <form action="{{route('post.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-1">
                        <label>tittle</label>
                        <input type="text" class="form-control" name="title" placeholder="title">
                        @error('title')
                        <small style="color: red;">{{ $message }}</small>
                         @enderror
                    </div>
                    <div class="mb-1">
                        <label>content</label>
                        <input type="text" class="form-control" name="content" placeholder="content">
                        @error('content')
                          <small style="color: red;">{{ $message }}</small>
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