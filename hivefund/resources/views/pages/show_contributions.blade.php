@extends('layouts.app')

@section('content')

@php
    $remaining = $campaign->goal - $campaign->amount_raised;
    $percentage = ($campaign->amount_raised / $campaign->goal)*100;
@endphp

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-xl-7 col-lg-7 col-md-9 col-sm-10">
            <header class="mb-3">
                <h2 class="text-center">{{ $campaign->title }}</h2>
                <section class="px-5 mb-4">
                    <div class="progress mt-3">
                        <div class="progress-bar" role="progressbar" style="width: {{ $percentage }}%" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </section>
                @if ($remaining > 0)
                    <h4 class="text-center mt-3">Still €{{ $remaining }} to go.</h4>
                    <h6 class="text-center text-muted">Donate to support their cause.</h6>
                @else
                    <h4 class="text-center mt-3">The campaign has reached it's goal !!!</h4>
                    <h6 class="text-center text-muted">But you can still donate to further support their cause.</h6>
                @endif
            </header>
            <hr>

            <div class="card p-4 border-0">
                <h5 class="text-center mb-4 fw-bold">Contributions</h5>
                @foreach($contributions as $contribution)
                    <div class="d-flex justify-content-between mb-3">
                        <span>
                            <strong>{{ $contribution->user && $contribution->user->account ? $contribution->user->account->name : 'No user found' }}</strong> 
                            donated {{ $contribution->value }}€
                        </span>
                        <span>{{ $contribution->transaction_date->format('d/m/Y') }}</span>
                    </div>
                @endforeach
            </div>

            <a href="{{ route('users.show', Auth::user()->id) }}" class="btn btn-secondary mt-4">Back to Profile</a>
        </div>
    </div>
</div>
@endsection 