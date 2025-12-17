@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/about-us.css') }}"> 
@endpush

@section('title', 'Platform Main Features')

@section('content')


<div class="about-hero-section text-white py-5 mb-5 shadow-lg">
    <div class="container text-center">
        <h1 class="h2 fw-bold mb-3">
            Core Features of HiveFund
        </h1>
        <p class="lead" style="color: #f0f4f8;">
            Explore the key functionalities of HiveFund that empower creators, backers, and communities to collaborate on meaningful projects.
        </p>
    </div>
</div>

<div class="container py-4">

    <div class="row mb-5 pb-4 border-bottom">
        <div class="col-12 text-center">
            <h2 class="fw-bold mb-4 text-brand">🚀 For Campaign Creators</h2>
            <p class="lead text-muted">Easy-to-use tools to launch, manage, and grow your campaign.</p>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card h-100 p-4 border-0 shadow-sm text-center">
                <span class="material-symbols-outlined text-primary-color mx-auto mb-3 fs-1">auto_stories</span>
                <h5 class="fw-bold text-brand">Simple Project Setup</h5>
                <p class="small text-muted mb-0">Create and launch your campaign with an intuitive interface, even including rich media support for your project description.</p>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card h-100 p-4 border-0 shadow-sm text-center">
                <span class="material-symbols-outlined text-primary-color mx-auto mb-3 fs-1">analytics</span>
                <h5 class="fw-bold text-brand">Real-Time Analytics</h5>
                <p class="small text-muted mb-0">Track donations, monitor progress, and gain insights with live dashboards that show how your campaign is performing.</p>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card h-100 p-4 border-0 shadow-sm text-center">
                <span class="material-symbols-outlined text-primary-color mx-auto mb-3 fs-1">payments</span>
                <h5 class="fw-bold text-brand">Secure Fund Withdrawal</h5>
                <p class="small text-muted mb-0">Quick and secure fund transfers, once your campaign reaches its goals, with reliable payment gateways.</p>
            </div>
        </div>
    </div>

    <div class="row mb-5 pb-4 border-bottom">
        <div class="col-12 text-center">
            <h2 class="fw-bold mb-4 text-brand">❤️ For Donors</h2>
            <p class="lead text-muted">Support causes you care about, with a transparent and secure donation experience.</p>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card h-100 p-4 border-0 shadow-sm text-center">
                <span class="material-symbols-outlined text-primary-color mx-auto mb-3 fs-1">verified_user</span>
                <h5 class="fw-bold text-brand">Verified Campaigns</h5>
                <p class="small text-muted mb-0">Only verified campaign creators and organizations are allowed to run campaigns, ensuring trust and legitimacy.</p>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card h-100 p-4 border-0 shadow-sm text-center">
                <span class="material-symbols-outlined text-primary-color mx-auto mb-3 fs-1">visibility_off</span>
                <h5 class="fw-bold text-brand">Anonymous Donations</h5>
                <p class="small text-muted mb-0">Donate anonymously to campaigns, keeping your personal information private from public view.</p>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card h-100 p-4 border-0 shadow-sm text-center">
                <span class="material-symbols-outlined text-primary-color mx-auto mb-3 fs-1">access_time</span>
                <h5 class="fw-bold text-brand">Campaign Updates</h5>
                <p class="small text-muted mb-0">Stay updated with progress reports and updates directly from the campaign creator.</p>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12 text-center">
            <h2 class="fw-bold mb-4 text-brand">🔒 Platform Core</h2>
            <p class="lead text-muted">Ensuring a safe, compliant, and reliable environment for users and campaigns.</p>
        </div>

        <div class="col-lg-4 offset-lg-2 mb-4">
            <div class="card h-100 p-4 border-0 shadow-sm text-center">
                <span class="material-symbols-outlined text-primary-color mx-auto mb-3 fs-1">security</span>
                <h5 class="fw-bold text-brand">Robust Security & Compliance</h5>
                <p class="small text-muted mb-0">HiveFund adheres to industry-standard security practices to protect all user data.</p>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card h-100 p-4 border-0 shadow-sm text-center">
                <span class="material-symbols-outlined text-primary-color mx-auto mb-3 fs-1">support_agent</span>
                <h5 class="fw-bold text-brand">24/7 Customer Support</h5>
                <p class="small text-muted mb-0">Our support team is available to help you via email and phone, ensuring you get the help you need whenever you need it.</p>
            </div>
        </div>
    </div>

</div>

@endsection