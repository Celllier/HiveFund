@extends('layouts.app')

@push('styles')
    <link rel = "stylesheet" href="{{ asset('css/about-us.css') }}">
@endpush

@section('title', 'About Us')


@section('content')

<div class="about-hero-section text-white py-4 mb-5 shadow-lg">
    <div class="container text-center">
        <h1 class="h3 fw-bold mb-2">
            HiveFund: Funding a Better World
        </h1>

        <p class="lead" style="color: #f0f4f8;">
            The unified platform that connects resources with ideas, driving projects and causes that transform communities.
        </p>
    </div>
</div>

<div class="container py-4">

    <section class="mb-5 p-4 rounded-3 border-start border-5 mission-section shadow-sm bg-light">

        <h2 class="fw-bold mb-3 text-brand">Our Mission</h2>
        
        <p class="lead">
            HiveFund is an innovative crowdfunding platform designed to connect people, organizations, and communities with the power to turn ideas into reality. By facilitating access to resources and supporting causes that make a positive impact, we aim to empower projects that drive meaningful change in the world.
        <p>
            We simplify the process of creating, managing, and supporting campaigns, allowing diverse groups to collaborate on meaningful initiatives. Whether you're supporting a cause or launching your own, HiveFund enables you to be part of something greater.
        </p>
    </section>


    <section class="mb-5">
        <h2 class="fw-bold mb-4 text-center text-brand">How It Works</h2>
        
        <div class="row row-cols-1 row-cols-md-2 g-4">
            
            <div class="col">
                <div class="card h-100 shadow border-brand card-hover-effect">
                    <div class="card-body p-4">
                        <span class="material-symbols-outlined text-primary-color fs-1 mb-3">account_circle</span>
                        <h5 class="card-title fw-bold text-dark">User Engagement and Control</h5>
                        <p class="card-text">
                            Visitors can easily explore campaigns and register as Users or Organizations. Once registered, Users gain access to creating, supporting, and managing campaigns, donating to organizations, and receiving personalized notifications. They also have full control over their profiles, including the ability to update personal information and delete their accounts at any time.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card h-100 shadow border-brand card-hover-effect">
                    <div class="card-body p-4">
                        <span class="material-symbols-outlined text-primary-color fs-1 mb-3">corporate_fare</span>
                        <h5 class="card-title fw-bold text-dark">Roles: Organizations and Administrators</h5>
                        <p class="card-text">
                            Funders and Creators contribute by launching campaigns, commenting, and donating, while Organizations maintain verified profiles, approve collaborations, and track donations. Special roles like "Birthday Celebrators" offer creative ways to gather support for personal causes. Administrators ensure the platform runs smoothly by moderating content, verifying organizations, and upholding the platform's integrity.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="text-center p-5 rounded-3 bg-light shadow-sm">
        <h2 class="fw-bold mb-4 text-dark">Our Core Values</h2>
        
        <div class="row justify-content-center g-5">
            <div class="col-md-4">
                <h5 class="fw-bold text-primary-color mb-2">Simplicity & Usability</h5>
                <p class="text-muted">HiveFund combines user-friendly design with powerful features. It integrates account management, authentication, and tools for filtering and searching campaigns by category.</p>
            </div>
            
            <div class="col-md-4">
                <h5 class="fw-bold text-primary-color mb-2">Clear Roles & Integrity</h5>
                <p class="text-muted">We provide clear roles for all users—ensuring transparency and fairness. Administrators monitor content to maintain a trustworthy and collaborative space for everyone.</p>
            </div>

            <div class="col-md-4">
                <h5 class="fw-bold text-primary-color mb-2">Community Engagement</h5>
                <p class="text-muted">By combining simplicity, role-based features, and community-driven initiatives, HiveFund fosters an environment where everyone can work together to support shared goals.</p>
            </div>
        </div>
    </section>

</div>
@endsection