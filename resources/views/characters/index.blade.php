@extends('layouts.app')

@section('content')

<h2 class="section-title">character introduction</h2>

<div class="row g-4">
    @foreach ($characters as $character)
        <div class="col-md-4" data-aos="zoom-in" data-aos-duration="800">
            <a href="{{ route('characters.show', $character) }}" class="text-decoration-none">
                <div class="character-card-tech">
                    <img src="{{ asset('images/characters/' . $character->image) }}" class="character-img-tech">

                    <h4 class="mt-3 text-light text-center">{{ $character->name }}</h4>
                </div>
            </a>
        </div>
    @endforeach
</div>

@endsection

<style>
.character-card-tech {
    background: rgba(0, 20, 40, 0.8);
    border: 2px solid #0af;
    border-radius: 14px;
    padding: 12px;
    box-shadow: 0 0 20px rgba(0,170,255,0.6);
    transition: 0.3s;
}

.character-card-tech:hover {
    transform: scale(1.05);
    box-shadow: 0 0 28px rgba(0,200,255,0.85);
}

.character-img-tech {
    width: 100%;
    height: 280px;
    object-fit: cover;
    border-radius: 10px;
    border: 2px solid #0af;
}
</style>
