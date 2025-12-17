
@push('scripts')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="{{ asset('js/organization.js') }}" defer></script> 
<script src="{{ asset('js/load-donation.js') }}" defer></script> 
@endpush

@extends('layouts.app')


@section('content')

@php
$campaign_donations = $total_raised - $direct_donations;
if ($donations_count == 0) $average_donation = 0;
else $average_donation = number_format($total_raised / $donations_count, 2);

$direct_pct = ($total_raised > 0) ? ($direct_donations / $total_raised) * 100 : 0;
$camp_pct = ($total_raised > 0) ? ($campaign_donations / $total_raised) * 100 : 0;
@endphp

<article class="container mt-4">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item"><a>{{ $account->name }}'s Dashboard</a></li>
        </ol>
    </nav>

    <header class="mt-4">
        <h2 class="mb-0 fw-bolder text-center">{{ $account->name }}'s Dashboard</h2>
        <h5 class="text-muted text-center">Find and Manage information about {{ $account->name }}</h5>
    </header>


    <section class="mt-5 pt-0">

        <section class="mt-4">
            <div class="row g-4 d-flex justify-content-center">
                
                {{-- Tile 1: Total Money Raised (Hero Card) --}}
                <div class="col-md-6 col-lg-5 mt-2">
                    <div class="card border-0 shadow-sm h-100 p-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.8rem;">Total Raised</h6>
                                    <h2 class="fw-bolder text-dark mb-0">
                                        € {{ number_format($total_raised, 2) }}
                                    </h2>
                                </div>
                                <div class="icon-shape bg-light text-success rounded-circle p-3">
                                    <i class="fa-solid fa-sack-dollar fa-xl"></i>
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <div class="d-flex justify-content-between text-muted small mb-1">
                                    <span>Direct: <strong>€{{ number_format($direct_donations, 2) }}</strong></span>
                                    <span>Campaigns: <strong>€{{ number_format($campaign_donations, 2) }}</strong></span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    {{-- Calculate percentages in controller, or inline --}}

                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $direct_pct }}%" aria-valuenow="{{ $direct_pct }}" aria-valuemin="0" aria-valuemax="100"></div>
                                    <div class="progress-bar bg-info" role="progressbar" style="width: {{ $camp_pct }}%" aria-valuenow="{{ $camp_pct }}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tile 2: Unique Funders --}}
                <div class="col-md-6 col-lg-3 mt-2">
                    <div class="card border-0 shadow-sm h-100 p-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-shape bg-light text-primary rounded-3 p-3 me-3">
                                    <i class="fa-solid fa-users fa-lg"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Unique Funders</h6>
                                    <h3 class="fw-bold mb-0">{{ $unique_funders }}</h3>
                                </div>
                            </div>
                            <p class="text-muted small mb-0">
                                People who have contributed to this organization.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Tile 3: Associated Campaigns --}}
                <div class="col-md-6 col-lg-4 mt-w">
                    <div class="card border-0 shadow-sm h-100 p-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-shape bg-light text-warning rounded-3 p-3 me-3">
                                    <i class="fa-solid fa-bullhorn fa-lg"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Active Campaigns</h6>
                                    <h3 class="fw-bold mb-0">{{ $active_campaigns }}</h3>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="badge bg-success bg-opacity-10 text-success me-2">
                                    <i class="fa-solid fa-arrow-up"></i> Active
                                </span>
                                <span class="text-muted small">visible to the public</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tile 3: Total Campaigns --}}
                <div class="col-md-6 col-lg-4 mt-2">
                    <div class="card border-0 shadow-sm h-100 p-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-shape bg-light rounded-3 p-3 me-3">
                                    <i class="fa-solid fa-book fa-lg"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Total Campaigns</h6>
                                    <h3 class="fw-bold mb-0">{{ $total_campaigns }}</h3>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <p class="text-muted small mb-0">
                                Total amount of campaigns associated to this organization.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tile 4: Average donation value --}}
                <div class="col-md-6 col-lg-4 mt-2">
                    <div class="card border-0 shadow-sm h-100 p-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-shape text-warning bg-light rounded-3 p-3 me-3">
                                    <i class="fa-solid fa-coins fa-lg"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Average Donation</h6>
                                    <h3 class="fw-bold mb-0">€ {{ $average_donation }}</h3>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <p class="text-muted small mb-0">
                                Average donation value to this organization.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </section>

    <br>
    <br>
    <br>

    <section class="mt-5">
        <header class="d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h4 class="fw-bolder mb-0">All Campaigns associated with {{ $account->name }}</h4>
                <h6 class="text-muted">Created by the Community</h6>
            </div>
            

            <div>
                <label class="me-2 fw-bolder text-muted">View all {{ $total_campaigns }}</label>
                <button id="prevAssociated" class="btn btn-outline-secondary fw-bolder"><i class="fa-solid fa-arrow-left"></i></button>
                <button id="nextAssociated" class="btn btn-outline-secondary fw-bolder"><i class="fa-solid fa-arrow-right"></i></button>
            </div>
        </header>

        <hr>
        
        <div class="mt-4">
            {{-- Associated Campaigns --}}
            <section id="results" class="d-flex flex-wrap gap-3 justify-content-center"></section>

            @include('partials.campaign-card-template')
            {{-- If no campaigns --}}
            @if($active_campaigns === 0)
            <div class="mx-auto">
                <h5 class="text-muted text-center mt-3 mb-0 fw-bolder">No associated campaigns yet.</h5>
            </div>
            @endif
        </div>
        
    </section>


    <div class="container mt-5">
        <hr>
        <div class="row mt-5">
            {{-- Organization details --}}
            <section class="col-12 col-md-6">
                <header class="d-flex align-items-center">
                    <h4 class="fw-bolder me-3">About {{ $account->name }}</h4>
                    <div class="icon-shape bg-light text-secondary rounded-circle p-2">
                        <a href="{{ route('organizations.edit', ['id' => $account->id ]) }}" class="text-reset">
                            <i class="fa-solid fa-pencil"></i>
                        </a>
                    </div>
                </header>
                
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

                <div class="mt-4">
                    <h5 class="fw-bolder">Verified on HiveFund</h5>
                    <p>{{ $org->verified_year }}</p>
                </div>

            </section>

            {{-- Recent Donations --}}
            <div class="col-12 col-md-6 pt-5 pt-md-0 d-flex flex-column align-items-start">
                <section class="w-100">
                    <header>
                        <h4 class="fw-bolder">All Donations</h4>
                        <div>
                            <label class="me-2 fw-bolder text-muted">View all {{ $donations_count }}</label>
                            <button id="prevDonation" class="btn btn-outline-secondary fw-bolder"><i class="fa-solid fa-arrow-left"></i></button>
                            <button id="nextDonation" class="btn btn-outline-secondary fw-bolder"><i class="fa-solid fa-arrow-right"></i></button>
                        </div>
                    </header>

                    <div id="donations" class="mt-3">
                    </div>
                    @if ($donations_count == '0')
                        <h5 class="text-muted">No donations yet!</h5>
                    @endif
                </section>
            </div>
        </div>
    </div>
</article>

<input type="hidden" value="{{ $account->id }}" name="id_org" id="id_org">
<input type="hidden" value="{{ $account->name }}" name="org_name" id="org_name">

@include('partials.donation-card-template')


@endsection