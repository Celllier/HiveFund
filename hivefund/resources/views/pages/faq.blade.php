@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/about-us.css') }}"> 
@endpush

@section('title', 'Frequently Asked Questions')

@section('content')

{{-- HERO SECTION --}}
<div class="about-hero-section text-white py-4 mb-5 shadow-lg">
    <div class="container text-center">
        <h1 class="h3 fw-bold mb-2">
            Frequently Asked Questions (FAQ)
        </h1>
        <p class="lead" style="color: #f0f4f8;">
            Find quick answers to common questions about campaigns, donations, and platform usage.
        </p>
    </div>
</div>

<div class="container py-4">

    <div class="row justify-content-center">
        <div class="col-lg-10">
            
        
            <h2 class="fw-bold mb-4 text-brand">Account Deletion & Anonymity</h2>
            
            <div class="accordion" id="faqAccordionAccount">

                <div class="accordion-item shadow-sm mb-3 rounded-3">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                            What happens to my data when I delete my account?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#faqAccordionAccount">
                        <div class="accordion-body text-muted">
                            Upon account deletion, your public shared data is anonymized but retained for record-keeping purposes.
                        </div>
                    </div>
                </div>

            </div>
            
            
            <h2 class="fw-bold mt-5 mb-4 text-brand">Donations</h2>

            <div class="accordion" id="faqAccordionDonations">
                
                <div class="accordion-item shadow-sm mb-3 rounded-3">
                    <h2 class="accordion-header" id="headingFour">
                        <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                            Can I donate to my own campaign?
                        </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordionDonations">
                        <div class="accordion-body text-muted">
                            Campaign creators cannot donate to their own campaigns.
                        </div>
                    </div>
                </div>

                <div class="accordion-item shadow-sm mb-3 rounded-3">
                    <h2 class="accordion-header" id="headingFive">
                        <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                            Can I make a donation without publicly revealing my identity?
                        </button>
                    </h2>
                    <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordionDonations">
                        <div class="accordion-body text-muted">
                            Yes, you can choose to make an anonymous donation, although the campaign creator will still see your details for record-keeping.
                        </div>
                    </div>
                </div>
                
            </div>

            <h2 class="fw-bold mt-5 mb-4 text-brand">Comments and Reports</h2>

            <div class="accordion" id="faqAccordionComments">

                <div class="accordion-item shadow-sm mb-3 rounded-3">
                    <h2 class="accordion-header" id="headingSix">
                        <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                            Can I leave a comment on a campaign I haven't donated to?
                        </button>
                    </h2>
                    <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#faqAccordionComments">
                        <div class="accordion-body text-muted">
                            Only users who have contributed to the campaign can leave comments.
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection