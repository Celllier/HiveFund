@extends('layouts.app')

@section('content')
<article class="d-flex flex-column align-items-center mt-4">
    <header>
        <h2 class="px-3">Register as Organization</h2>
        <hr>
    </header>
        <form class="shadow p-3 rounded" method="POST" action="{{ url('/register/organization') }}" class="shadow p-3 d-flex flex-column gap-2 rounded">
            @csrf
            <section class="row">
                <div class="col">
                    <h6 class="text-center">Organization Info</h6>
                </div>

                <div class="col">
                    <h6 class="text-center">Authentication Info</h6>
                </div>
            </section>
            
            <article class="row align-items-center">
                 <div class="col border-end pe-4 d-flex flex-column gap-2">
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
                        placeholder="Enter organization name"
                    >
                    @error('name')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror


                    <label for="contact_email">Contact E-Mail Address</label>
                    <input
                        id="contact_email"
                        type="email"
                        name="contact_email"
                        class="form-control"
                        value="{{ old('contact_email') }}"
                        required
                        autocomplete="contact_email"
                        inputmode="email"
                        placeholder="Enter contact email"
                    >
                    @error('contact_email')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror


                    <label for="registration_number">Registration Number (EIN, NIPC)</label>
                    <input
                        id="registration_number"
                        type="text"
                        name="registration_number"
                        class="form-control"
                        value="{{ old('registration_number') }}"
                        required
                        autocomplete="registration_number"
                        placeholder="Enter registration number (EIN, NIPC)"
                    >
                    @error('registration_number')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror

                    <label for="established_year">Established Year</label>
                    <input
                        id="established_year"
                        type="number"
                        name="established_year"
                        class="form-control"
                        value="{{ old('established_year') }}"
                        required
                        min="1801"
                        max="2026"
                        autocomplete="established_year"
                        placeholder="Enter established year"
                    >
                    @error('established_year')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror

                    <label for="address">Address (optional)</label>
                    <input
                        id="address"
                        type="text"
                        name="address"
                        class="form-control"
                        value="{{ old('address') }}"
                        autocomplete="address"
                        placeholder="Enter address (optional)"
                    >
                    @error('address')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col ps-4 d-flex flex-column gap-2">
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
                    >
                    @error('email')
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
                    >
                </div>
            </article>

            <section class="d-flex justify-end mt-4 gap-2">
                <a class="btn btn-outline-primary" href="{{ route('login') }}">Login</a>
                <button class="btn btn-primary" type="submit">Register</button>
            </section>
        </form>
</article>

@endsection