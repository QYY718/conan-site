@extends('layouts.app')

@section('content')

<div class="banner-container mb-5">
    <div class="banner-row">

        <div class="banner-left" data-aos="fade-right" data-aos-duration="1200">
            <h1 class="fw-bold display-5 mb-3 text-light">
                Detective Conan - Plot Summary
            </h1>

            <p class="lead mb-4 text-light">The truth is always the same!</p>

            <a href="{{ route('characters.index') }}" class="btn btn-main btn-lg me-3">
                View the character introduction
            </a>

            <a href="{{ route('movies.index') }}" class="btn btn-outline-light btn-lg">
                Movie Watchlist
            </a>
        </div>

        <div class="banner-right" data-aos="fade-left" data-aos-duration="1200">
            <img src="/images/main/conan-group.webp"
                 class="banner-image"
                 alt="Conan Group Photo">
        </div>

    </div>
</div>


<div class="container">
    <h2 class="section-title">story synopsis</h2>

    <p>
        High school student detective Shinichi Kudo was injected with a mysterious drug while tracking the black-clad organization.
His body shrank to the size of a child, and from then on, he began a new life under the name Koganei Kondou.
    </p>

    <p>
        Conan concealed his identity and moved into the Mori Detective Agency. In each case, he searched for clues related to the black-clad organization...
    </p>
</div>

@endsection


<style>
.banner-container {
    margin-top: 30px;
}

.banner-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 40px;
    background: rgba(0,0,0,0.55);
    backdrop-filter: blur(4px);
    border-radius: 15px;
}

.banner-left {
    width: 50%;
}

.banner-right {
    width: 45%;
}

.banner-image {
    width: 100%;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.6);
    object-fit: cover;
}

@media (max-width: 768px) {
    .banner-row {
        flex-direction: column;
        text-align: center;
    }

    .banner-left, .banner-right {
        width: 100%;
    }

    .banner-right {
        margin-top: 20px;
    }
}
</style>
