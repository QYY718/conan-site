<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('plot') }}">Database of Detective Conan</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('plot') }}">synopsis</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('characters.index') }}">character introduction</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('cases.index') }}">Classic cases</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('gadgets.index') }}">Conan Props</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('movies.index') }}">Movie Watchlist</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('favorites.index') }}">My favorite</a></li>
            </ul>

            <ul class="navbar-nav">
                @auth
                    <li class="nav-item">
                        <span class="nav-link text-secondary">Welcome，{{ Auth::user()->name }}</span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-main btn-sm">Exit</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="btn btn-outline-light btn-sm me-2" href="{{ route('login') }}">log in</a></li>
                    <li class="nav-item"><a class="btn btn-main btn-sm" href="{{ route('register') }}">register</a></li>
                @endauth

                

            </ul>
        </div>
    </div>
</nav>
