@extends('layout')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h5>{{ $post->title }}</h5>
    </div>
    <div class="card-body">
        <p>{{ $post->body }}</p>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>
@endsection
