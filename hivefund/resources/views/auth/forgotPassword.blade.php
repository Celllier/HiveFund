@extends('layouts.app')

@section('content')
<article class="d-flex flex-column align-items-center">
    <header>
        <h2 class="px-3">Reset Password</h2>
        <hr>
    </header>

    @if (session('status'))
        <p class="success">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="d-flex flex-column gap-2 shadow p-3 rounded">
        @csrf

        <label for="email">Email</label>
        <input id="email" type="email" name="email" class="form-control" autofocus required inputmode="email" value="{{ old('email') }}" placeholder="Enter your email">
        @error('email')
            <span class="error">{{ $message }}</span>
        @enderror


        <button type="submit" class="btn btn-primary mt-2">Send Reset Link</button>
    </form>
</article>
@endsection
