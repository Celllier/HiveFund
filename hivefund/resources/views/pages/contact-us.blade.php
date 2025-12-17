@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/about-us.css') }}">
@endpush

@section('title', 'Contact Us')

@section('content')

<div class="about-hero-section text-white py-4 mb-5 shadow-lg">
    <div class="container text-center">
        <h1 class="h3 fw-bold mb-2">
            Get in Touch with HiveFund
        </h1>
        <p class="lead" style="color: #f0f4f8;">
            We are here to help you with your campaigns, donations, and platform inquiries.
        </p>
    </div>
</div>

<div class="container py-4">

    <div class="row justify-content-center d-flex align-items-stretch g-4 mb-5">
        
        <div class="col-lg-6"> 
            <div class="card shadow-lg border-0 rounded-3 h-100 bg-white"> <!-- Alterado para 'bg-white' e sombra 'shadow-sm' -->
                
                <div class="card-body p-4 p-md-5">
                    <h3 class="fw-bold mb-4 text-brand">Contact Details & Support</h3>

                    <div class="d-flex align-items-start mb-4 border-bottom pb-3">
                        <span class="material-symbols-outlined text-primary-color me-3 fs-3 flex-shrink-0">mail</span>
                        <div>
                            <p class="mb-0 fw-bold text-brand">Email Support</p>
                            <a href="mailto:support@hivefund.com" class="text-decoration-none text-primary-color">support@hivefund.com</a>
                            <p class="text-muted small mb-0">For general inquiries and technical assistance.</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4 border-bottom pb-3">
                        <span class="material-symbols-outlined text-primary-color me-3 fs-3 flex-shrink-0">call</span>
                        <div>
                            <p class="mb-0 fw-bold text-brand">Phone Support</p>
                            <p class="text-muted mb-0">+1 (555) 123-4567</p>
                            <p class="text-muted small mb-0">Available Monday to Friday, 9am - 5pm WET.</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start">
                        <span class="material-symbols-outlined text-primary-color me-3 fs-3 flex-shrink-0">location_on</span>
                        <div>
                            <p class="mb-0 fw-bold text-brand">Office Address</p>
                            <p class="text-muted mb-0">123 Crowdfunding Lane, Hive City, Portugal</p>
                            <p class="text-muted small mb-0">Please note: Visits by appointment only.</p>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-lg border-0 rounded-3 h-100 bg-white"> <!-- Alterado para 'bg-white' e sombra 'shadow-sm' -->
                <div class="card-body p-4 p-md-5">
                    <h3 class="fw-bold mb-4 text-brand">Before You Contact Us</h3>
                    <p>
                        For quick answers, please check our Frequently Asked Questions (FAQ) section. We have comprehensive guides on campaign setup, donation processes, and account management.
                    </p>
                    <div class="mb-4">
                        <a href="/faq" class="btn btn-primary-color fw-bold">
                            Visit FAQ Section
                        </a>
                    </div>

                    <h3 class="fw-bold mb-4 text-brand">Press & Media</h3>
                    <p class="mb-0">
                        For media inquiries or partnership opportunities, please contact our dedicated press team.
                    </p>
                    <a href="mailto:media@hivefund.com" class="text-decoration-none text-primary-color fw-bold">media@hivefund.com</a>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
