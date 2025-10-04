@extends('layouts.app')

@section('content')
<div class="container">
    <h1>All Posts</h1>

    <a href="{{ route('posts.create') }}" class="btn btn-primary mb-3">Create New Post</a>

    <div id="posts">
        @foreach($posts as $post)
            <div class="card mb-3" id="post-{{ $post->id }}">
                <div class="card-body">
                    <h5 class="card-title">{{ $post->title }}</h5>
                    <h6 class="card-subtitle mb-2 text-muted">By {{ $post->author->name ?? 'Unknown' }} - {{ $post->created_at->diffForHumans() }}</h6>
                    <p>Comments: <span class="comments-count-{{ $post->id }}">{{ $post->comments_count }}</span></p>
                    <p class="card-text">{{ Str::limit($post->content, 200) }}</p>
                    <a href="{{ route('posts.show', $post->id) }}" class="btn btn-sm btn-outline-secondary">Read More</a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
