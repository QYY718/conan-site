@extends('layouts.app')

@section('content')

<h2 class="section-title">The Detective Conan Movie Series</h2>

<div class="row g-4">
    @foreach ($movies as $movie)
        <div class="col-md-4" data-aos="fade-up">

            <div class="movie-card-golden">

                <a href="{{ route('movies.show', $movie->id) }}">
                    <img src="{{ asset('images/movies/' . $movie->image) }}" 
                         class="movie-img-golden" 
                         alt="{{ $movie->title }}">
                </a>

                <div class="p-3">
                    <a href="{{ route('movies.show', $movie->id) }}" 
                       class="text-decoration-none">
                        <h4 class="text-gold fw-bold">{{ $movie->title }}</h4>
                    </a>

                    <p class="text-light">
                        {{ \Illuminate\Support\Str::limit($movie->description, 80) }}
                    </p>

                    <a href="{{ route('movies.show', $movie->id) }}" 
                       class="btn btn-main btn-sm mt-2">
                        View details
                    </a>

                </div>
            </div>

        </div>
    @endforeach
</div>

@endsection

<style>
.text-gold { color: #e7c883; }

.movie-card-golden {
    background: linear-gradient(145deg, #000, #1a1a1a);
    border: 1px solid #7a5f27;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 0 20px rgba(255,211,120,0.25);
    transition: 0.3s ease;
}

.movie-card-golden:hover {
    transform: translateY(-6px);
    box-shadow: 0 0 30px rgba(255,225,140,0.6);
}

.movie-img-golden {
    width: 100%;
    height: 320px;
    object-fit: cover;
    border-bottom: 1px solid #7a5f27;
}
</style>
