
@push('scripts')
    <script src="{{ asset('js/discovery.js') }}" defer></script>
    <script src="{{ asset('js/index.js') }}" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@extends('layouts.app')

@section('content')

<section class="container mt-4">

    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Discovery</a></li>
            <li class="breadcrumb-item">{{ $category->name }}</li>
        </ol>
    </nav>

    <header class="mt-4">
        <h2 class="mb-0">Discover {{ $category->name }} fundraisers</h2>
        <h4 class="text-muted">Help others by donating to their fundraisers</h4>
        <hr>
    </header>

    <div id="results" class="row g-2 my-4 d-flex justify-content-center"></div>

    @include('partials.campaign-card-template')

    <div id="noResultsCampaign" class="d-none d-flex flex-column align-items-center">
        <h4 class="text-muted pt-3 border-top ">No more Results to show</h4>
        <h6 class="text-muted">Try to use another search term</h6>
    </div>
</section>

<input type="hidden" value="{{ $category->id }}" name="id_category" id="id_category">

@endsection