@extends('layouts.app')

@section('content')
<h1>{{ $caseFile->title }}</h1>

@auth
<form method="POST" 
      action="{{ route('favorite.toggle', ['type' => 'case', 'id' => $caseFile->id]) }}">
    @csrf
    <button class="btn btn-main mb-3">
        @if(auth()->user()->favoriteCases()->where('target_id', $caseFile->id)->exists())
            ❤️ Remove from Favorites
        @else
            🤍 Add to Favorites
        @endif
    </button>
</form>
@else
    <p><a href="{{ route('login') }}" class="text-info">Log in</a> to add to favorites.</p>
@endauth


@if($caseFile->image)
    <img src="{{ asset('images/cases/' . $caseFile->image) }}" class="img-fluid mb-3">
@endif

<p>{{ $caseFile->description }}</p>
@endsection
