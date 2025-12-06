@extends('layouts.app')

@section('content')

<h2 class="section-title">Conan's gadgets</h2>

<div class="row g-4">
    @foreach ($gadgets as $gadget)
    <div class="col-md-4" data-aos="fade-up">

        <div class="gadget-display-card">

            <img src="{{ asset('/images/gadgets/' . $gadget->image) }}" class="gadget-img">

            <div class="p-3">
                <h4 class="text-light">{{ $gadget->name }}</h4>

                <p class="text-light">
                    <a href="{{ route('gadgets.show', $gadget->id) }}" class="text-light" style="text-decoration:none;">
                        {{ \Illuminate\Support\Str::limit($gadget->description, 80) }}

                    </a>
                </p>

                <a href="{{ route('gadgets.show', $gadget->id) }}" class="btn btn-outline-light btn-sm">
                    View details
                </a>

            </div>

        </div>

    </div>
    @endforeach
</div>

@endsection

<style>
.gadget-display-card {
    background: rgba(30,30,30,0.9);
    border: 2px solid #555;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: inset 0 0 20px rgba(255,255,255,0.2), 0 4px 15px rgba(0,0,0,0.6);
    transition: .3s;
}

.gadget-display-card:hover {
    transform: translateY(-7px);
    box-shadow: inset 0 0 25px rgba(255,255,255,0.3), 0 8px 20px rgba(0,0,0,0.8);
}

.gadget-img {
    width: 100%;
    height: 260px;
    object-fit: cover;
    border-bottom: 2px solid #555;
}
</style>
