@extends('layouts.app')

@section('content')
<div class="container py-5" style="max-width: 600px;">

    <h2 class="mb-4 text-center">Register</h2>

    <div class="card p-4 shadow-sm">

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Username</label>
                <input id="name" type="text" 
                       class="form-control @error('name') is-invalid @enderror" 
                       name="name" value="{{ old('name') }}" required autofocus>

                @error('name')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" type="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       name="email" value="{{ old('email') }}" required>

                @error('email')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       name="password" required>

                @error('password')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password-confirm" class="form-label">Confirm Password</label>
                <input id="password-confirm" type="password" 
                       class="form-control" 
                       name="password_confirmation" required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('login') }}" class="btn btn-outline-secondary">
                    Already have an account?
                </a>

                <button type="submit" class="btn btn-main">
                    Register
                </button>
            </div>

        </form>

    </div>

</div>
@endsection
