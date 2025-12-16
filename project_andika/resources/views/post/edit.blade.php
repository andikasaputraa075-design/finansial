@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>edit Data Post</center>
                </div>
                <form action="{{route('post.update', $datapost->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-3">
                        <label>tittle</label>
                        <input type="text" class="form-control" name="title" value="{{$datapost->title}}">
                    </div>
                    <div class="mb-3">
                        <label>content</label>
                        <input type="text" class="form-control" name="content" value="{{$datapost->content}}">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">edit</button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection