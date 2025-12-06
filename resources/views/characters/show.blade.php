@extends('layouts.app')

@section('content')

<div class="character-bg">
    <div class="container py-4">

        <div class="row mb-4 character-card" data-aos="fade-up" data-aos-duration="900">
            <div class="col-md-4 mb-3">
                <img src="{{ asset('images/characters/' . $character->image) }}"
                     class="img-fluid rounded shadow">
            </div>

            <div class="col-md-8">
                <h1 class="text-light fw-bold mb-3">{{ $character->name }}</h1>
                <p class="text-light">{{ $character->description }}</p>

                @auth
                    <form method="POST" action="{{ route('favorite.toggle', ['type'=>'character', 'id'=>$character->id]) }}">
                        @csrf
                        <button class="btn btn-main" style="font-size: 1.2rem;">
                            @if(auth()->user()->favoriteCharacters()->where('target_id', $character->id)->exists())
                                ❤️ Cancel Favorite
                            @else
                                🤍 Add to Favorites
                            @endif
                        </button>
                    </form>
                @else
                    <p><a href="{{ route('login') }}" class="text-info">Log in</a> to favorite this character</p>
                @endauth

            </div>
        </div>

        <h3 class="text-light mb-3">Comments</h3>

        @forelse($character->comments as $comment)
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

                    <input type="hidden" name="commentable_id" value="{{ $character->id }}">
                    <input type="hidden" name="commentable_type" value="App\Models\Character">

                    <textarea name="content" rows="4" class="form-control mb-2"
                              placeholder="Write your comment..."></textarea>

                    <button class="btn btn-main">Submit Comment</button>
                </form>
            </div>
        @else
            <p class="mt-3 text-light">
                <a class="text-info" href="{{ route('login') }}">Log in</a> to add a comment
            </p>
        @endauth

    </div>
</div>

@endsection

<style>
.character-bg {
    background: radial-gradient(circle at top left,
                rgba(0, 168, 255, 0.12),
                rgba(0, 0, 0, 0.9)),
                url("/images/main/conan-lines.png");
    background-size: cover;
    background-attachment: fixed;
    padding-top: 20px;
    padding-bottom: 40px;
}

.character-card {
    background: rgba(10, 20, 40, 0.85);
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    backdrop-filter: blur(6px);
}

.comment-box {
    background: rgba(0, 0, 0, 0.55);
    border-left: 4px solid #1aa3ff;
    padding: 15px 18px;
    border-radius: 8px;
    margin-bottom: 15px;
}
</style>
