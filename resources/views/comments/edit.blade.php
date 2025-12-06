@extends('layouts.app')

@section('content')

<div class="container mt-5 text-light">

    <h2 class="mb-4">Edit Comment</h2>

    <form method="POST" action="{{ route('comments.update', $comment->id) }}">
        @csrf
        @method('PUT')

        <textarea name="content" class="form-control mb-3" rows="4">{{ $comment->content }}</textarea>

        <button class="btn btn-main">Save Changes</button>
    </form>

</div>

@endsection
