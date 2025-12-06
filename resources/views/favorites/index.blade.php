@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h2 class="mb-4">My Favorites Collection ⭐</h2>

    {{-- 角色收藏 --}}
    <h3 class="section-title">Characters ❤️</h3>

    @php
        $characters = auth()->user()->favoriteCharacters()->get();
    @endphp

    @if($characters->isEmpty())
        <p class="text-secondary">You haven't collected any characters yet.</p>
    @else
        <div class="row g-4">
            @foreach($characters as $fav)
                <div class="col-md-4">
                    <div class="favorite-card">
                        <img src="{{ asset('images/characters/' . $fav->target->image) }}"
                             class="favorite-img"
                             alt="{{ $fav->target->name }}">

                        <div class="p-3">
                            <h5 class="text-light">{{ $fav->target->name }}</h5>
                            <p class="text-secondary">
                                {{ \Illuminate\Support\Str::limit($fav->target->description, 80) }}
                            </p>
                            <a href="{{ route('characters.show', $fav->target->id) }}"
                               class="btn btn-main btn-sm">View Details</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif



    {{-- 电影收藏 --}}
    <h3 class="section-title mt-5">Movies 🎬</h3>

    @php
        $movies = auth()->user()->favoriteMovies()->get();
    @endphp

    @if($movies->isEmpty())
        <p class="text-secondary">You haven't collected any movies yet.</p>
    @else
        <div class="row g-4">
            @foreach($movies as $fav)
                <div class="col-md-4">
                    <div class="favorite-card">
                        <img src="{{ asset('images/movies/' . $fav->target->image) }}"
                             class="favorite-img"
                             alt="{{ $fav->target->title }}">

                        <div class="p-3">
                            <h5 class="text-light">{{ $fav->target->title }}</h5>
                            <p class="text-secondary">
                                {{ \Illuminate\Support\Str::limit($fav->target->description, 80) }}
                            </p>
                            <a href="{{ route('movies.show', $fav->target->id) }}"
                               class="btn btn-main btn-sm">View Details</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif



    {{-- 案件收藏 --}}
    <h3 class="section-title mt-5">Classic Cases 🔍</h3>

    @php
        $cases = auth()->user()->favoriteCases()->get();
    @endphp

    @if($cases->isEmpty())
        <p class="text-secondary">You haven't collected any cases yet.</p>
    @else
        <div class="row g-4">
            @foreach($cases as $fav)
                <div class="col-md-4">
                    <div class="favorite-card">
                        <img src="{{ asset('images/cases/' . $fav->target->image) }}"
                             class="favorite-img"
                             alt="{{ $fav->target->title }}">

                        <div class="p-3">
                            <h5 class="text-light">{{ $fav->target->title }}</h5>
                            <p class="text-secondary">
                                {{ \Illuminate\Support\Str::limit($fav->target->description, 80) }}
                            </p>
                            <a href="{{ route('cases.show', $fav->target->id) }}"
                               class="btn btn-main btn-sm">View Details</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif



    {{-- 道具收藏 --}}
    <h3 class="section-title mt-5">Gadgets 🛠</h3>

    @php
        $gadgets = auth()->user()->favoriteGadgets()->get();
    @endphp

    @if($gadgets->isEmpty())
        <p class="text-secondary">You haven't collected any gadgets yet.</p>
    @else
        <div class="row g-4">
            @foreach($gadgets as $fav)
                <div class="col-md-4">
                    <div class="favorite-card">
                        <img src="{{ asset('images/gadgets/' . $fav->target->image) }}"
                             class="favorite-img"
                             alt="{{ $fav->target->name }}">

                        <div class="p-3">
                            <h5 class="text-light">{{ $fav->target->name }}</h5>
                            <p class="text-secondary">
                                {{ \Illuminate\Support\Str::limit($fav->target->description, 80) }}
                            </p>
                            <a href="{{ route('gadgets.show', $fav->target->id) }}"
                               class="btn btn-main btn-sm">View Details</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>

@endsection



{{-- ======================= 样式 ======================= --}}
<style>

.favorite-card {
    background: rgba(20, 20, 20, 0.85);
    border: 1px solid #333;
    border-radius: 12px;
    overflow: hidden;
    transition: .3s;
}

.favorite-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.6);
}

/* 统一尺寸的图片 */
.favorite-img {
    width: 100%;
    height: 260px;
    object-fit: cover;
    border-bottom: 2px solid #444;
}

</style>
