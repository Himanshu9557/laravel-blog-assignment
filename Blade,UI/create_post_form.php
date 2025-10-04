@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create Post</h1>

    <form method="POST" action="{{ route('posts.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input name="title" class="form-control" value="{{ old('title') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" rows="6" class="form-control" required>{{ old('content') }}</textarea>
        </div>
        <button class="btn btn-primary">Create</button>
    </form>
</div>
@endsection

<!-- Comment form -->
<form id="commentForm">
    @csrf
    <input type="hidden" name="post_id" value="{{ $post->id }}">
    <div class="mb-3">
        <textarea name="comment" class="form-control" rows="3" required></textarea>
    </div>
    <button id="submitComment" class="btn btn-sm btn-primary">Submit</button>
</form>

<!-- Comments list -->
<ul id="commentsList">
    @foreach($post->comments as $c)
        <li id="comment-{{ $c->id }}">{{ $c->user->name }}: {{ $c->comment }}</li>
    @endforeach
</ul>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$('#commentForm').on('submit', function(e){
    e.preventDefault();
    const data = $(this).serialize();

    $.ajax({
        method: 'POST',
        url: '/api/comments', // you'll create this API
        data: data,
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        success: function(res){
            // prepend or append new comment to commentsList
            $('#commentsList').prepend('<li id="comment-'+res.id+'">' + res.user_name + ': ' + res.comment + '</li>');
            // update comments count on the post page if present
            const countEl = $('.comments-count-{{ $post->id }}');
            if (countEl.length) {
                const current = parseInt(countEl.text() || '0', 10);
                countEl.text(current + 1);
            }
            $('#commentForm')[0].reset();
        },
        error: function(xhr){
            alert('Could not post comment. ' + (xhr.responseJSON?.message ?? ''));
        }
    });
});
</script>
