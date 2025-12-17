@extends('layouts.app')

@push('styles')
    <link rel = "stylesheet" href="{{ asset('css/profile.css') }}">
@endpush

@section('title', 'My Profile')

@section('content')

@php
$isOwner = Auth::user() && Auth::user()->id == $account->id;
$isAdmin = Auth::user() && Auth::user()->isAdmin();
@endphp


<div class="profile-container container-fluid py-4">


    {{-- Breadcrumbs --}}
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $account->name }}'s Profile</li>
        </ol>
    </nav>

    {{-- Title --}}
    <div class="d-flex align-items-center mb-3 flex-wrap">
        <h1 class="profile-main-title fw-bold me-4">{{ $account->name }}'s Profile</h1>

        @can('ban', $account->user)
            <form action="{{ route('user-moderation.ban', $account->user->id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit"
                        class="btn btn-outline-danger px-3 py-1"
                        onclick="return confirm('Are you sure you want to ban this user?')">
                    Ban User
                </button>
            </form>
        @endcan

        @can('unban', $account->user)
            <form action="{{ route('user-moderation.unban', $account->user->id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit"
                        class="btn btn-outline-success px-3 py-1"
                        onclick="return confirm('Are you sure you want to unban this user?')">
                    Unban User
                </button>
            </form>
        @endcan
    </div>

    <hr>

    {{-- User Information --}}
    <div class="row my-4">


        <div class="col-12">
            <div class="card profile-header-card shadow-sm p-4">
                <div class="d-flex align-items-center w-100">

                    <img src="{{ $account->profile_picture_url }}" alt="Profile Picture" class="profile-picture flex-shrink-0">

                    <div class="ms-4 profile-info flex-grow-1">
                        <div class="fw-bold profile-name mb-1">{{ $account->name }}</div>
                        <p><strong> Email:</strong> {{ $account->email }}</p>
                        <p><strong> Description:</strong> {{ $account->description }}</p>
                        <p class="text-muted"> <strong>Born on:</strong> {{ $user?->date_of_birth?->format('d/m/Y') ?? '' }}</p>
                    </div>

                    <div class="card-body-actions">
                        @if((Auth::id() === $account->id && $account->status == 'active') || Auth::user()->isAdmin())
                            <a href="{{ route('profile.edit', ['id' => $account->id]) }}" class="btn btn-primary btn-sm btn-edit-profile btn-action-full"> Edit Profile</a>
                        @endif

                        @if($isOwner && $account->status == 'active')
                            <form action="{{ route('profile.destroy', ['id' => $account->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete your account?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm btn-action-full btn-delete-profile">Delete Account</button>
                            </form>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>


    {{-- My Campaigns --}}

   
    <section class="campaigns-section mt-5 mb-5">

        <h3 class="mt-5 mb-4">My Campaigns</h3>

        @if($isOwner && $account->status == 'active')
        <a href="{{ route('campaigns.create') }}" class="btn btn-primary mb-3">
            + Create Campaign
        </a>
        @endif

        <div class="row g-2 mb-5 d-flex" id="results">
            @foreach($myCampaigns as $campaign)

                @php
                    $image = $campaign->first_photo_url;
                @endphp

                @if($campaign->status == 'ongoing' || $campaign->status == 'completed')
                    <div class="campaign-card col-md-3" style="max-width:20em">
                        <div class="card shadow-sm h-100 mw-25">
                            
                            {{-- Campaign Image --}}
                            <img class="campaign-card-photo card-img-top mw-10" src="{{ $image }}" alt="Campaign image" style="max-height:200px; object-fit: cover;">
                            
                            {{-- Card Body --}}
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title mb-2">
                                    <a href="{{ route('campaigns.show', $campaign->id) }}" class="campaign-card-link text-decoration-none">{{ $campaign->title }}</a>
                                </h5>

                                <p class="campaign-card-creator text-muted small mb-2">by {{ $campaign->owner->name }}</p>

                                {{-- Progress Bar --}}
                                <div class="mb-3">
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar" style="width: {{ $campaign->amount_raised / $campaign->goal * 100 }}%" aria-valuenow="{{ $campaign->amount_raised }}" aria-valuemin="0" aria-valuemax="{{ $campaign->goal }}"></div>
                                    </div>
                                </div>

                                {{-- Raised Amount --}}
                                <p class="campaign-card-raised fw-bold mt-auto">Raised: {{ number_format($campaign->amount_raised, 2) }}€</p>


                                {{-- Show Contributions --}}
                                <a href="{{ route('campaigns.contributions', $campaign->id) }}" class="btn btn-success mt-3">View Contributions</a>

                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </section>

    <hr>

    <h3 class="mt-5 mb-4">Favorite Campaigns</h3>

    <div class="row mb-5 g-4">

        @foreach($favoriteCampaigns as $campaign)

            @php
                $image = $campaign->first_photo_url;
            @endphp

            <div class="campaign-card col-md-3" style="max-width:20em">
                <div class="card shadow-sm h-100 mw-25">

                    {{-- Campaign Image --}}
                    <img class="campaign-card-photo card-img-top mw-10"
                        src="{{ $image }}"
                        alt="Campaign image"
                        style="max-height:200px; object-fit: cover;">

                    {{-- Card Body --}}
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title mb-2">
                            <a href="{{ route('campaigns.show', $campaign->id) }}"
                                class="campaign-card-link text-decoration-none">
                                {{ $campaign->title }}
                            </a>
                        </h5>

                        <p class="campaign-card-creator text-muted small mb-2">
                            by {{ $campaign->owner->name }}
                        </p>

                        {{-- Progress Bar --}}
                        <div class="mb-3">
                            <div class="progress">
                                <div class="progress-bar"
                                    role="progressbar"
                                    style="width: {{ min(100, $campaign->amount_raised / $campaign->goal * 100) }}%"
                                    aria-valuenow="{{ $campaign->amount_raised }}"
                                    aria-valuemin="0"
                                    aria-valuemax="{{ $campaign->goal }}">
                                </div>
                            </div>
                        </div>

                        {{-- Raised Amount --}}
                        <p class="campaign-card-raised fw-bold mt-auto">
                            Raised: {{ number_format($campaign->amount_raised, 2) }}€
                        </p>
                    </div>

                </div>
            </div>

        @endforeach

    </div>

    <hr>

    {{-- Supported Campaigns --}}
   
    <section class="campaigns-section mt-5 mb-5">
        
        <h3 class="mt-5 mb-4">Supported Campaigns</h3>
        <div class="row g-2 my-4 d-flex " id="results">

            @foreach($supportedCampaigns as $campaign)

                @php
                    $image = $campaign->first_photo_url;
                @endphp


                <div class="campaign-card col-md-3" style="max-width:20em">
                    <div class="card shadow-sm h-100 mw-25">


                        {{-- Campaign Image --}}
                        <img class="campaign-card-photo card-img-top mw-10" src="{{ $image }}" alt="Campaign image" style="max-height:200px; object-fit: cover;">
                        
                        {{-- Card Body --}}
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title mb-2"><a href="{{ route('campaigns.show', $campaign->id) }}" class="campaign-card-link text-decoration-none">{{ $campaign->title }}</a></h5>

                            <p class="campaign-card-creator text-muted small mb-2">by {{ $campaign->owner->name }}</p>

                            {{-- Progress Bar --}}
                            <div class="mb-3">
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" style="width: {{ $campaign->amount_raised / $campaign->goal * 100 }}%" aria-valuenow="{{ $campaign->amount_raised }}" aria-valuemin="0" aria-valuemax="{{ $campaign->goal }}"></div>
                                </div>
                            </div>

                            {{-- Raised Amount --}}
                            <p class="campaign-card-raised fw-bold mt-auto">Raised: {{ number_format($campaign->amount_raised, 2) }}€</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    

    
</div>
@endsection
    