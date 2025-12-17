@push('scripts')
    <script src="{{ asset('js/contribution.js') }}" defer></script>
@endpush


@extends('layouts.app')

@section('content')

@php
    $isCampaign = $type === 'campaign';

    if ($isCampaign) {
        $remaining = $campaign->goal - $campaign->amount_raised;
        $percentage = ($campaign->amount_raised / $campaign->goal) * 100;
    }
@endphp

<div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-xl-7 col-lg-7 col-md-9 col-sm-10">
                <header class="mb-3">
                    <h2 class="text-center" style="overflow-wrap: break-word; word-break: break-word;">
                        @if ($isCampaign)
                            {{ $campaign->title }}
                        @else
                            {{ $organization->account->name }}
                        @endif
                    </h2>

                    @if ($isCampaign)
                        <section class="px-5 mb-4">
                            <div class="progress mt-3">
                                <div class="progress-bar" role="progressbar" style="width: {{ $percentage }}%" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </section>

                        @if ($remaining > 0)
                            <h4 class="text-center mt-3">Still €{{ $remaining }} to go.</h4>
                            <h6 class="text-center text-muted">Donate to support their cause.</h6>
                        @else
                            <h4 class="text-center mt-3">The campaign has reached its goal!</h4>
                            <h6 class="text-center text-muted">But you can still donate to further support their cause.</h6>
                        @endif
                    @endif
                </header>

                <hr>

                <div class="card p-4 donation-card border-0">
                    <h2 class="h5 card-title mb-4 fw-bold text-center">Make Your Contribution</h2>
                    <form id="donation-form"
                        method="POST"
                        action="{{ $isCampaign
                            ? route('campaign.donate.post', ['id' => $campaign->id])
                            : route('organization.donate.post', ['id' => $organization->id]) }}">

                        @csrf

                        @if ($isCampaign)
                            <input type="hidden" name="id_campaign" value="{{ $campaign->id }}">
                        @endif
                        <input type="hidden" name="id_org" value="{{ $isCampaign ? $campaign->id_org : $organization->id }}">

                        <fieldset class="mb-4">
                            <legend class="h6 text-muted mb-3 border-bottom pb-2">Enter your donation</legend>
                            
                            <!-- Preset Donation Amounts (Buttons) -->
                            <div class="d-flex justify-content-around mb-3 flex-wrap gap-2">
                                <button type="button" class="btn btn-lg btn-donation-amount px-4" data-amount="5">€5</button>
                                <button type="button" class="btn btn-lg btn-donation-amount px-4" data-amount="20">€20</button>
                                <button type="button" class="btn btn-lg btn-donation-amount px-4" data-amount="100">€100</button>
                                <button type="button" class="btn btn-lg btn-donation-amount px-4" data-amount="500">€500</button>
                            </div>
                            
                            <!-- Custom Amount Input -->
                            <label for="custom-amount" class="form-label visually-hidden">Custom Amount</label>
                            <div class="input-group">
                                <span class="input-group-text fw-bold">€</span>
                                <input type="number" class="form-control form-control-lg" id="custom-amount" placeholder="Other amount" min="5" step="0.01" value="5" name="value" required>
                            </div>
                        </fieldset>

                        <fieldset class="mb-4">
                            <legend class="h6 text-muted mb-3 border-bottom pb-2">Payment Details</legend>
                            <section class="container">
                                <!-- Payment Method Radio Buttons -->
                                <div class="row">
                                    <section class="col-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="payment_method" id="creditCard" value="creditCard" checked>
                                            <label class="form-check-label" for="creditCard">
                                                Credit Card
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="payment_method" id="debitCard" value="debitCard">
                                            <label class="form-check-label" for="debitCard">
                                                Debit Card
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="payment_method" id="bankTransfer" value="bankTransfer">
                                            <label class="form-check-label" for="bankTransfer">
                                                Bank Transfer
                                            </label>
                                        </div>
                                    </section>

                                    <section class="col-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="payment_method" id="payPal" value="payPal">
                                            <label class="form-check-label" for="payPal">
                                                PayPal
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="payment_method" id="applePay" value="applePay">
                                            <label class="form-check-label" for="applePay">
                                                Apple Pay
                                            </label>
                                        </div>
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="radio" name="payment_method" id="googlePay" value="googlePay">
                                            <label class="form-check-label" for="googlePay">
                                                Google Pay
                                            </label>
                                        </div>
                                    </section>
                                </div>
                            </section >                             
                            
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control rounded-2" id="cardName" placeholder="Name on Card" name="card_holder" value="{{ old('card_holder') }}" required>
                                <label for="cardName">Name on Card</label>
                                @error('card_holder')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control rounded-2" id="cardNumber" placeholder="Card Number" inputmode="numeric" pattern="[0-9]{12,19}" maxlength="19" name="card_number" value="{{ old('card_number') }}" required>
                                <label for="cardNumber">Card Number</label>
                            </div>
                            
                            <!-- Card Expiry and CVC-->
                            <div class="row">
                                <div class="col-6 d-flex">
                                    <div class="form-floating" style="width:6em;">
                                        <input type="number" class="form-control rounded-2" id="expiry-month" placeholder="1" min="1" max="12" name="month" value="{{ old('month') }}" required>
                                        <label for="expiry">Month</label>
                                    </div>
                                    <div class="form-floating">
                                        <input type="number" class="form-control rounded-2" id="expiry-year" placeholder="2025" min="2025" max="2040" name="year" value="{{ old('year') }}" required>
                                        <label for="expiry">Year</label>
                                    </div>                                        
                                </div>
                                <div class="col-6">
                                    <div class="form-floating">
                                        <input type="number" class="form-control rounded-2" id="cvc" placeholder="CVC" min="100" max="9999" name="cvc" value="{{ old('cvc') }}" required>
                                        <label for="cvc">CVC</label>
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                        
                        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill mt-3 fw-bold">Donate Now</button>
                        
                        <p class="text-center mt-3 small text-muted">Your donation is securely processed and tax-deductible.</p>
                    </form>
                </div>
            </div>
        </div> 
</div>


@endsection




