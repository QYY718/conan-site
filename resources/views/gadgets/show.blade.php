@extends('layouts.app')

@section('content')
<h1>{{ $gadget->name }}</h1>

@auth
<form method="POST" 
      action="{{ route('favorite.toggle', ['type' => 'gadget', 'id' => $gadget->id]) }}">
    @csrf
    <button class="btn btn-main mb-3">
        @if(auth()->user()->favoriteGadgets()->where('target_id', $gadget->id)->exists())
            ❤️ Remove from Favorites
        @else
            🤍 Add to Favorites
        @endif
    </button>
</form>
@else
    <p><a href="{{ route('login') }}" class="text-info">Log in</a> to add to favorites.</p>
@endauth


@if($gadget->image)
    <img src="{{ asset('images/gadgets/' . $gadget->image) }}" class="img-fluid mb-3">
@endif

<p>{{ $gadget->description }}</p>
@endsection
