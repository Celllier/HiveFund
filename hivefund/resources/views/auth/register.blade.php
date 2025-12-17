@extends('layouts.app')

@push('scripts')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@section('content')
<article class="d-flex flex-column align-items-center mt-4">
  <header>
    <h2 class="px-3">Register as User</h2>
    <hr>
  </header>
  <form method="POST" action="{{ url('/register') }}" class="shadow p-3 d-flex flex-column gap-2 rounded">
    @csrf

    <label for="name">Name</label>
    <input
        id="name"
        type="text"
        name="name"
        class="form-control"
        value="{{ old('name') }}"
        required
        autofocus
        autocomplete="name"
        placeholder="Enter your name"
    >
    @error('name')
      <small class="text-danger">{{ $message }}</small>
    @enderror

    <label for="email">E-Mail Address</label>
    <input
        id="email"
        type="email"
        name="email"
        class="form-control"
        value="{{ old('email') }}"
        required
        autocomplete="email"
        inputmode="email"
        placeholder="Enter your email"
    >
    @error('email')
      <small class="text-danger">{{ $message }}</small>
    @enderror

    <label for="birth_date">Date of Birth (optional)</label>
    <input
        id="birth_date"
        type="date"
        name="birth_date"
        class="form-control"
        value="{{ old('birth_date') }}"
        autocomplete="birth_date"
        inputmode="birth_date"
    >
    @error('birth_date')
      <small class="text-danger">{{ $message }}</small>
    @enderror

    <label for="password">Password</label>
    <input
        id="password"
        type="password"
        name="password"
        class="form-control"
        required
        autocomplete="new-password"
        placeholder="Create a password"
    >
    @error('password')
      <small class="text-danger">{{ $message }}</small>
    @enderror

    <label for="password-confirm">Confirm Password</label>
    <input
        id="password-confirm"
        type="password"
        name="password_confirmation"
        class="form-control"
        required
        autocomplete="new-password"
        placeholder="Confirm your password"
    >

    <button class="btn btn-primary mt-2" type="submit">Register</button>
    <a class="btn btn-outline-primary" href="{{ route('login') }}">Login</a>

    <a class="btn btn-dark mt-3" href="{{ route('google-auth') }}"><i class="fa-brands fa-google me-2"></i> Continue with Google</a>

</form>
</article>

@endsection