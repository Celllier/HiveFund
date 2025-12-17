@extends('layouts.app')

@push('scripts')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@section('content')
<article class="d-flex flex-column align-items-center mt-4">
    <header>
        <h2 class="px-3">Login</h2>
        <hr>
    </header>
    
    <form method="POST" action="{{ route('login') }}" class="d-flex flex-column gap-2 shadow p-3 rounded">
        @csrf

        <label for="email">E-mail</label>
        <input
            id="email"
            name="email"
            type="email"
            class="form-control"
            value="{{ old('email') }}"
            required
            autofocus
            inputmode="email"
            autocomplete="email"
            placeholder="Enter your email "
        >
        @error('email')
            <span id="email-error" class="error" role="alert">
                {{ $message }}
            </span>
        @enderror

        <label for="password" >Password</label>
        <input
            id="password"
            name="password"
            type="password"
            class="form-control"
            required
            autocomplete="current-password"
            placeholder="Enter your password"
        >
        @error('password')
            <span id="password-error" class="error" role="alert">
                {{ $message }}
            </span>
        @enderror

        <div class="mt-1 mb-2">
            <a href="{{ route('password.request') }}">Forgot your password?</a>
        </div>

        <button class="btn btn-primary mt-2" type="submit">Login</button>
        <a class="btn btn-outline-primary" href="{{ route('register') }}">Register</a>
        <a class="btn btn-dark mt-3" href="{{ route('google-auth') }}"><i class="fa-brands fa-google me-2"></i> Continue with Google</a>
        <section>
            <span class="text-muted">Represent an NGO?</span>
            <a href="{{ route('register.org') }}">Register here</a>
        </section>

        @if (session('status'))
            <p class="success" role="status">{{ session('status') }}</p>
        @endif


    </form>
</article>

@endsection