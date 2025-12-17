@push('scripts')
    <script src="{{ asset('js/index.js') }}" defer></script>
    <script src="{{ asset('js/filter.js') }}" defer></script>
    <script src="{{ asset('js/search-org.js') }}" defer></script>
    <script src="{{ asset('js/order.js') }}" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@extends('layouts.app')

@section('content')


@include('partials.organization-card-template')

<div class="container-fluid pb-4 pt-2 mt-4" id="indexPage">

    <article class="px-5">
        <section class="d-flex flex-column align-items-left mb-4">
            <h2 id="title" class="text-center">Search for Campaigns</h2>
            <h5 id="sub-title" class="text-muted text-center">Find fundraisers by their title, description or keyword</h5>
        </section>


        <section class="card p-3 mt-3 bg-light">
            <div class="row d-flex justify-content-between g-3 align-items-center">
                
                {{-- Primary Filters --}}
                <div id="filters" class="col-auto">
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        
                        {{-- Category --}}
                        <div class="filter-item" style="min-width: 200px;">
                            <div class="form-floating">
                                <select id="categoryFilter" class="form-select border-0 shadow-none">
                                    <option value="">All Categories</option>
                                    @foreach ( $categories as $category )
                                        <option value="{{ $category->name }}" data-id="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <label for="categoryFilter" class="text-muted small">Category</label>
                            </div>
                        </div>

                        {{-- Min Goal --}}
                        <div class="filter-item" style="max-width: 130px;">
                            <div class="form-floating">
                                <input id="minGoalFilter" class="form-control border-0 shadow-none" type="number" min="50" placeholder="Min">
                                <label for="minGoalFilter" class="text-muted small">Min €</label>
                            </div>
                        </div>

                        {{-- Max Goal --}}
                        <div class="filter-item" style="max-width: 130px;">
                            <div class="form-floating">
                                <input id="maxGoalFilter" class="form-control border-0 shadow-none" type="number" min="50" placeholder="Max">
                                <label for="maxGoalFilter" class="text-muted small">Max €</label>
                            </div>
                        </div>

                        {{-- Date --}}
                        <div class="filter-item" style="width: 160px;">
                            <div class="form-floating">
                                <input id="dateFilter" class="form-control border-0 shadow-none" type="date" placeholder="Date">
                                <label for="dateFilter" class="text-muted small">After</label>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Toggles --}}
                <div class="col-auto">
                    <div class="d-flex d-inline-flex flex-wrap justify-content-center gap-2 align-items-center">
                        
                            <input type="checkbox" class="btn-check" id="organizations-btn" autocomplete="off">
                            <label class="btn btn-outline-secondary fw-semibold" for="organizations-btn">
                                <i class="fa-solid fa-building me-1"></i> Organizations
                            </label>

                            <input type="checkbox" class="btn-check" id="recent-btn" autocomplete="off">
                            <label class="btn btn-outline-secondary fw-semibold" for="recent-btn">
                                <i class="fa-solid fa-clock-rotate-left"></i> Recent
                            </label>

                            <input type="checkbox" class="btn-check" id="favorited-btn" autocomplete="off">
                            <label class="btn btn-outline-secondary fw-semibold" for="favorited-btn">
                                <i class="fa-solid fa-heart"></i> Most Favorited
                            </label>

                        {{-- Clear Button --}}
                        <button id="clearFilters" class="btn btn-link text-decoration-none text-muted fw-bold">
                            <i class="fa-solid fa-times me-1"></i> Clear
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </article>


    {{-- Results Grid --}}
    <div id="results" class="row g-2 my-4 d-flex justify-content-center"></div>

    @include('partials.campaign-card-template')

    <section id="noResultsCampaign" class="d-none d-flex flex-column align-items-center">
        <h4 class="text-muted pt-3 border-top ">No more Results to show</h4>
        <h6 class="text-muted">Try to use another search term</h6>
    </section>

</div>

<input type="hidden" id="status" value="ongoing">

@endsection
