@extends('layouts.app')

@section('content')

<h2 class="section-title">classic casas</h2>

<div class="row g-4">
    @foreach ($cases as $case)
        <div class="col-md-4" data-aos="zoom-in" data-aos-duration="800">
            <div class="case-notebook-card">
                <img src="{{ asset('/images/cases/' . $case->image) }}" class="case-img">

                <div class="p-3">
                    <h4 class="fw-bold">{{ $case->title }}</h4>
                    <p>{{ \Illuminate\Support\Str::limit($case->description, 80) }}</p>


                    <a href="{{ route('cases.show', $case) }}" class="btn btn-main btn-sm">View details</a>
                </div>
            </div>
        </div>
    @endforeach
</div>

@endsection

<style>
.case-notebook-card {
    background: #faf4e637;
    border: 2px solid #b89b72;
    border-radius: 18px;
    box-shadow: 2px 4px 18px rgba(0,0,0,0.4);
    transform: rotate(-1deg);
    transition: 0.3s ease;
}

.case-notebook-card:hover {
    transform: rotate(1deg) scale(1.03);
}

.case-img {
    width: 100%;
    height: 260px;
    object-fit: cover;
    border-bottom: 2px dashed #b89b72;
}
</style>
