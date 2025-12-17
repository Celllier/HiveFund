@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/create-campaign-form.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/create-campaign-form.js') }}" defer></script>
@endpush

@section('content')

<div class="create-campaign-form container-fluid py-4">

    {{-- Breadcrumbs --}}
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('users.show', Auth::user()->id ) }}">{{ Auth::user()->name ?? 'Guest' }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Create a New Campaign</li>
        </ol>
    </nav>

    {{-- Title --}}
    <h1 class="create-campaign-form-title mb-4">Create Campaign</h1>

    <hr>

    {{-- Create form --}}
    
    <form action="{{ route('campaigns.store') }}" method="POST" enctype="multipart/form-data">
        
        @csrf
        <section class="card-form my-5 card-fields">

            <label for="campaign_title" class="form-label fw-bold">Campaign Title</label>
            <input type="text" name="title" class="form-control mb-4" id="campaign_title" value="{{ old('title') }}" placeholder="Enter a title for campaign...">
             @error('title')
                <div class="text-danger mb-4">{{ $message }}</div>
            @enderror

            <label class="form-label fw-bold">Category</label>
            <div class="dropdown" id="category_dropdown_wrapper">
                <button id="categoryDropdownBtn" class="btn btn-outline-secondary dropdown-toggle w-100 text-start mb-4" type="button" data-bs-toggle="dropdown">
                    -- Select Category --
                </button>
                <ul class="dropdown-menu w-100 mb-4" style="max-height: 200px; overflow-y: auto;">
                    @foreach($categories as $category)
                        <li>
                            <a class="dropdown-item" href="#" data-value="{{ $category->id }}">
                                {{ $category->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
                <input type="hidden" name="category" id="selected_category" value="{{ old('category') }}">
            </div>
            @error('category')
                <div class="text-danger mb-4">{{ $message }}</div>
            @enderror

            <label for="campaign_goal" class="form-label fw-bold">Goal</label>
            <input type="text" name="goal" class="form-control mb-4" id="campaign_goal" placeholder="100.00" value="{{ old('goal') }}">
            @error('goal')
                <div class="text-danger mb-4">{{ $message }}</div>
            @enderror

            <label for="campaign_description" class="form-label fw-bold">Description</label>
            <textarea class="form-control mb-4" name="description" id="campaign_description" placeholder="Describe your campaign..." rows="5">{{ old('description') }}</textarea>
            @error('description')
                <div class="text-danger mb-4">{{ $message }}</div>
            @enderror


            <label for="campaign_deadline_date" class="form-label fw-bold">Deadline Date</label>
            <div class="d-flex gap-2 mb-4">
                <input type="number" class="form-control" name="day" placeholder="DD" min="1" max="31" value="{{ old('day') }}">
                <input type="number" class="form-control" name="month" placeholder="MM" min="1" max="12" value="{{ old('month') }}">
                <input type="number" class="form-control" name="year" placeholder="YYYY" min="2025" value="{{ old('year') }}">
            </div>
            @error('day')
                <div class="text-danger mb-4">{{ $message }}</div>
            @enderror
            @error('month')
                <div class="text-danger mb-1">{{ $message }}</div>
            @enderror
            @error('year')
                <div class="text-danger mb-4">{{ $message }}</div>
            @enderror

            <label class="form-label fw-bold">Associate Organization (optional)</label>

            <div class="dropdown" id="organization_dropdown_wrapper">
                <button class="btn btn-outline-secondary dropdown-toggle w-100 text-start mb-4" type="button" data-bs-toggle="dropdown">
                    -- Select Organization --
                </button>
                <ul class="dropdown-menu w-100" style="max-height: 200px; overflow-y: auto;">
                    @foreach($organizations as $organization)
                        <li>
                            <a class="dropdown-item" href="#" data-value="{{ $organization->id }}">
                                {{ $organization->account->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
                <input type="hidden" name="organization" id="selected_organization" value="{{ old('organization') }}">
            </div>

            <label for="campaign_photos" class="form-label fw-bold">Upload Photos</label>
            <input type="file" class="form-control" id="campaign_photos" name="photos[]" multiple accept="image/*">
            <small class="form-text text-muted mb-4">You can select up to 10 photos.</small>
            @error('photos')
                <div class="text-danger mb-4">{{ $message }}</div>
            @enderror

        </section>

        <hr>

        <button type="submit" class="create-campaign-btn btn btn-primary d-block mx-auto my-5">
            Create Campaign
        </button>
    </form>
</div>

@endsection