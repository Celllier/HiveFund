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

    <form method="POST" action="{{ route('password.update') }}" class="d-flex flex-column gap-2 shadow p-3 rounded">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <label for="email">Email</label>
        <input id="email" type="email" name="email" class="form-control" autofocus required inputmode="email" value="{{ old('email') }}" placeholder="Enter your email">
        @error('email')
            <span class="error">{{ $message }}</span>
        @enderror

        <label for="password">New Password</label>
        <input id="password" type="password" name="password" class="form-control" required placeholder="Enter your password">
        @error('password')
            <span class="error">{{ $message }}</span>
        @enderror

        <label for="password_confirmation">Confirm Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required placeholder="Confirm your password">

        <button type="submit" class="btn btn-primary mt-2">Reset Password</button>
    </form>
</article>
@endsection
