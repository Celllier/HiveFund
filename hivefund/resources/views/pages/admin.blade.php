@push('scripts')
    <script src="{{ asset('js/admin.js') }}" defer></script>
@endpush

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@extends('layouts.app')

@section('content')

<h1 class="fw-bold mt-4">Welcome to the Admin Dashboard!</h1>

<hr>

<article class="mt-5">
    <header class="mb-3">
        <h5>Pending Reports:</h5>
        <hr>
    </header>

    <div class="row">
        <div class="col-md-4">
            <div class="card p-3 mb-3">
                <p class="text-muted">View and manage unresolved campaign reports submitted by users.</p>
                <a href="{{ route('reports.index') }}" class="btn btn-primary">View Reports</a>
            </div>
        </div>
    </div>
</article>

<article class="mt-5">
    <header class="mb-3">
        <h5>Unverified Organizations:</h5>
        <hr>
    </header>

    <div class="row">
        <div class="col-md-4">
            <div class="card p-3 mb-3">
                <p class="text-muted">View and verify registered organizations.</p>
                <a href="{{ route('unverified-organizations.index') }}" class="btn btn-primary">View Organizations</a>
            </div>
        </div>
    </div>
</article>

<article class="mt-5">
    <header>
        <form id="user-search-form" class="w-100 mx-auto d-flex flex-column" style="">
            <article class="d-flex justify-content-between align-items-center">
                <section>
                    <h5>Search for Users:</h5>
                    <h6 class="text-muted">Find Users by their name, description or keyword</h6>
                </section>

                <section>
                    <button id="most-recent" type="button" class="btn btn-outline-secondary">Most Recent</button>
                </section>            
            </article>

            <input type="search" id="user-search" name="q" class="form-control" placeholder="Search for user..." aria-label="Search">
        </form>
    </header>
    <hr>

    <section id="results" class="mt-4">
    </section>
    <button id="load-more" type="button" class="btn btn-primary d-none mt-3">Load more</button>

    <template id="user-card-template">
        <article class="user-card">
            <header>
                <img class="user-card-photo" src="" alt="User image">
            </header>

            <section>
                <h3 class="user-card-name">
                    <a class="user-card-link" href=""></a>
                </h3>
            </section>
        </article>
    </template>
</article>

<article class="mt-5" style="max-width:60em;">
    <header class="mb-3">
        <h5 >Create users:</h5>
        <hr>
    </header>

    <form id="createUserForm" method="post" action="{{ route('register.post') }}">
        @csrf
        <label for="name">Full Name:</label>
        <input type="text" class="form-control" id="name" name="name" placeholder="Enter full name" value="{{ old('name') }}" required>
        @error('name')
                <small class="text-danger">{{ $message }}</small>
        @enderror
        <br><br>

        <label for="email">Email Address:</label>
        <input type="email" class="form-control" id="email" name="email" placeholder="Enter email address" value="{{ old('email') }}" required>
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        <br><br>   

        <label for="password">Password:</label>
        <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
        @error('password')
            <small class="text-danger">{{ $message }}</small>
        @enderror
        <br><br>

        <label for="password-confirm">Confirm Password:</label>
        <input type="password" class="form-control" id="password-confirm" name="password_confirmation" placeholder="Confirm password" required>
        <br><br>

        <label for="birth_date">Date of Birth (optional):</label>
        <input type="date" class="form-control" id="birth_date" name="birth_date" value="{{ old('birth_date') }}">
        @error('birth_date')
            <small class="text-danger">{{ $message }}</small>
        @enderror
        <br><br>

        <input type="hidden" name="created_by_admin" value="1">
        <button type="submit" class="btn btn-primary">Create User</button>
    </form>
</article>

@endsection