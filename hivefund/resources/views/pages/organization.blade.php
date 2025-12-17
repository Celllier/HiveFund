
@push('scripts')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="{{ asset('js/organization.js') }}" defer></script>
@endpush

@extends('layouts.app')


@section('content')

@php
    $user = Auth::user();

    $can_edit = false;
    if ($user && ($user->id === $account->id || $user->isAdmin())) {
        $can_edit = true;
    }

    $disabled = false;
    if ($user && ($user->isAdmin() || $user->isOrganization())) {
        $disabled = true;
    }
@endphp



<header class="mt-4">
    {{-- Breadcrumbs --}}
    <nav class="container" style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/?type=organization') }}">Organizations</a></li>
            <li class="breadcrumb-item"><a>{{ $account->name }}</a></li>
        </ol>
    </nav>

    <article class="d-flex flex-column align-items-center mx-auto">
        <div style="" class="rounded-circle overflow-hidden border shadow">
            <img src="{{ $account->getProfilePictureUrlAttribute() }}" alt="{{ $account->name }}" class="img-fluid rounded-circle" style="object-fit: cover; width:10em; height:10em;">
        </div>
        <h1 class="mt-2 me-3 fw-bold d-flex align-items-center gap-2">
            {{ $account->name }}

            @if ($org->is_verified)
                <span class="material-symbols-outlined text-primary" style="font-size: 1.2em;">
                    verified
                </span>
            @endif
        </h1>
        <p class="text-center fs-6 px-4" style="max-width:45em;" >{{ $account->description }}</p>

        <section class="d-flex flex-column align-items-center mt-3 mb-3" style="max-width:45em;">
            {{-- Interaction Buttons --}}
            <div class="d-flex flex-wrap justify-content-center">
                <button class="btn btn-lg btn-primary fw-bold shadow me-2" @if($disabled) disabled @endif >
                    Start Fundraiser
                </button>

                <a href="{{ route('organization.donate', $org->id) }}"
                class="btn btn-lg btn-outline-primary fw-bold shadow me-2
                        {{ $disabled ? 'disabled' : '' }}"
                @if($disabled) aria-disabled="true" @endif>
                    Donate Now
                </a>

                @php
                    $isFavorited = Auth::check() && $org->favoritedByUsers->contains(Auth::id());
                @endphp

                <form action="{{ $isFavorited 
                        ? route('organizations.unfavorite', $org->id) 
                        : route('organizations.favorite', $org->id) }}" method="POST" class="d-inline">

                    @csrf
                    @if($isFavorited)
                        @method('DELETE')
                    @endif

                    <button type="submit" class="btn btn-lg fw-bold shadow me-2 {{ $isFavorited ? 'btn-danger' : 'btn-outline-danger' }}" style="border-radius:100%;" @if($disabled) disabled @endif>
                        <i class="fa-{{ $isFavorited ? 'solid' : 'regular' }} fa-heart"></i>
                    </button>
                </form>

                @if ($can_edit)
                <a class="btn btn-lg btn-outline-secondary fw-bold shadow me-2" href="{{ route('organizations.edit', ['id' => $account->id]) }}" style="border-radius:100%;">
                    <i class="fa-solid fa-pencil"></i>
                </a>
                @endif
            </div>
        </section>
    </article>

</header>


<article class="container mt-5">
    <header class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h4 class="fw-bolder mb-0">Fundraisers from the Community</h4>
            <h6 class="text-muted">Created by supporters like you</h6>
        </div>

        <div>
            <label class="me-2 fw-bolder text-muted">View all {{ $campaign_count }}</label>
            <button id="prevAssociated" class="btn btn-outline-secondary fw-bolder"><i class="fa-solid fa-arrow-left"></i></button>
            <button id="nextAssociated" class="btn btn-outline-secondary fw-bolder"><i class="fa-solid fa-arrow-right"></i></button>
        </div>

    </header>

    <div class="mt-4">
        {{-- Associated Campaigns --}}
        <section id="results" class="d-flex flex-wrap gap-3 justify-content-center"></section>
        @include('partials.campaign-card-template')
        {{-- If no campaigns --}}
        @if($campaign_count === 0)
        <div class="mx-auto">
            <h5 class="text-muted text-center mt-3 mb-0 fw-bolder">Organization has no associated campaigns.</h5>
            <h6 class="text-muted text-center fw-bolder">Be the first to do it!</h6>
        </div>
        @endif

</div>
</article>

<article class="container mt-5">
    <hr>
    <div class="row mt-5">
        {{-- Organization details --}}
        <section class="col-12 col-md-6">
            <h4 class="fw-bolder">About {{ $account->name }}</h4>

            <p style="max-width:30em;">{{ $account->description }}</p>

            <div class="mt-4">
                <h5 class="fw-bolder ">Contact email</h5>
                <p>{{ $org->contact_email }}</p>
            </div>

            <div class="mt-4">
                <h5 class="fw-bolder ">Address</h5>
                <p>{{ $org->address }}</p>
            </div>

            <div class="mt-4">
                <h5 class="fw-bolder">Tax ID</h5>
                <p>{{ $org->registration_number }}</p>
            </div>

            <div class="mt-4">
                <h5 class="fw-bolder">Established</h5>
                <p>{{ $org->established_year }}</p>
            </div>
            
            @if ($org->verified_year)
            <div class="mt-4">
                <h5 class="fw-bolder">Verified on HiveFund</h5>
                <p>{{ $org->verified_year }}</p>
            </div>
            @endif


        </section>

        {{-- Recent Donations --}}
        <section class="col-12 col-md-6 pt-5 pt-md-0 d-flex flex-column align-items-end">
            <div>
                <header>
                    <h4 class="fw-bolder">Recent Donations</h4>
                </header>
                {{-- Donations --}}
                <section class="mt-3">
                    @foreach ($contributions as $contribution)
                        @include('partials.donation-card', ['contribution' => $contribution])
                    @endforeach

                    {{-- If no donations --}}
                    @if ($contributions->isEmpty())
                        <p>No contributions. Be the first to do it!</p>
                    @endif
                </section>
            </div>
        </section>
    </div>
</article>

<input type="hidden" value="{{ $account->id }}" name="id_org" id="id_org">
<input type="hidden" value="ongoing" name="status" id="status">

@endsection
