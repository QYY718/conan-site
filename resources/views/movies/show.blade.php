@extends('layouts.app')

@section('content')
<div class="container py-5">

    <h2 class="text-gold fw-bold mb-4">{{ $movie->title }}</h2>

    <img src="{{ asset('images/movies/' . $movie->image) }}" 
         class="w-100 mb-4 rounded shadow"
         style="max-height: 450px; object-fit: cover;">

    <div class="movie-card-golden p-4 mb-5">
        <h4 class="text-gold">Introduction</h4>
        <p class="text-light">{{ $movie->description }}</p>

        @auth
            <form method="POST" action="{{ route('favorite.toggle', ['type' => 'movie', 'id' => $movie->id]) }}">
                @csrf
                <button class="btn btn-main mt-3">
                    @if(auth()->user()->favoriteMovies()->where('target_id', $movie->id)->exists())
                        ❤️ Already added to Favorites
                    @else
                        🤍 Add to Favorites
                    @endif
                </button>
            </form>
        @else
            <p class="mt-3 text-warning">Log in to use Favorites.</p>
        @endauth
    </div>

    <h3 class="text-light mb-3">Comments</h3>

    @forelse($movie->comments as $comment)
        <div class="p-3 mb-3 bg-dark rounded text-light shadow-sm">
            <strong>{{ $comment->user->name }}</strong>
            <span class="text-secondary" style="font-size: 12px;">
                • {{ $comment->created_at->diffForHumans() }}
            </span>

            <p class="mt-2">{{ $comment->content }}</p>

@if($comment->user_id === Auth::id())
    <a href="{{ route('comments.edit', $comment->id) }}" class="btn btn-warning btn-sm me-2">
        ✏ Edit
    </a>

    <form method="POST" class="d-inline" action="{{ route('comments.destroy', $comment->id) }}">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger btn-sm">🗑 Delete</button>
    </form>
@endif


        </div>
    @empty
        <p class="text-secondary">No comments yet.</p>
    @endforelse

    @auth
        <div class="mt-4">
            <h4 class="text-gold">Leave a Comment</h4>

            <form action="{{ route('comments.store') }}" method="POST">
    @csrf

    <input type="hidden" name="commentable_id" value="{{ $movie->id }}">
    <input type="hidden" name="commentable_type" value="App\Models\Movie">

    <textarea name="content" class="form-control mb-2" rows="4" placeholder="Write your comment..."></textarea>

    <button class="btn btn-main">Submit Comment</button>
</form>

        </div>
    @endauth

</div>

@endsection

<style>
.text-gold { color: #e7c883; }

.movie-card-golden {
    background: linear-gradient(145deg, #000, #1a1a1a);
    border: 1px solid #7a5f27;
    border-radius: 12px;
    box-shadow: 0 0 20px rgba(255,211,120,0.25);
}
</style>
