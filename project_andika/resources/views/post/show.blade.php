@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <center>show Data Post</center>
                </div>
                <form action="{{route('post.show', $datapost->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-1">
                        <label>tittle</label>
                        <input type="text" class="form-control" name="title" value="{{$datapost->title}}" disabled>
                    </div>
                    <div class="mb-1">
                        <label>content</label>
                        <input type="text" class="form-control" name="content" value="{{$datapost->content}}" disabled>
                    </div>
                    
                    
                    <a href="{{route('post.index')}}" class="btn btn-primary">back</a>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection