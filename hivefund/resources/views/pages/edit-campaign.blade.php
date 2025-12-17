@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/edit-campaign-form.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/edit-campaign-form.js') }}" defer></script>
@endpush

@section('content')

<div class="edit-campaign-form container-fluid py-4">

    {{-- Breadcrumbs --}}
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Campaigns</a></li>
            <li class="breadcrumb-item"><a href="{{ route('campaigns.show', $campaign->id) }}">{{ $campaign->title }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit campaign</li>
        </ol>
    </nav>

    {{-- Title --}}
    <h1 class="edit-campaign-form-title mb-4">Edit Campaign</h1>

    <hr>

    {{-- Edit form --}}
    <form action="{{ route('campaigns.update', $campaign->id) }}" method="POST">

        @csrf
        @method('PUT')

        <section class="card-form my-5 card-fields">

            <label for="campaign_title" class="form-label fw-bold">Campaign Title</label>
            <input type="text" class="form-control mb-4" name="title" id="campaign_title" placeholder="Enter a title for campaign..." value="{{ old('title', $campaign->title) }}">
            @error('title')
                <div class="text-danger mb-1">{{ $message }}</div>
            @enderror

            <label for="campaign_goal" class="form-label fw-bold">Goal</label>
            <input type="text" class="form-control mb-4" name="goal" id="campaign_goal" placeholder="100.00" value="{{ old('goal', $campaign->goal) }}" @if($campaign->amount_raised > 0) disabled @endif >
            @error('goal')
                <div class="text-danger mb-1">{{ $message }}</div>
            @enderror

            <label for="campaign_description" class="form-label fw-bold">Description</label>
            <textarea class="form-control mb-4" name="description" id="campaign_description" placeholder="Describe your campaign..." rows="5">{{ old('description', $campaign->description) }}</textarea>
            @error('description')
                <div class="text-danger mb-1">{{ $message }}</div>
            @enderror

            <label for="campaign_deadline_date" class="form-label fw-bold">Deadline Date</label>
            <div class="d-flex gap-2 mb-4">
                <input type="number" name="day" class="form-control" placeholder="DD" min="1" max="31" value="{{ old('day', $campaign->deadline_date->day) }}" @if($campaign->amount_raised > 0) disabled @endif >
                <input type="number" name="month" class="form-control" placeholder="MM" min="1" max="12" value="{{ old('month', $campaign->deadline_date->month) }}" @if($campaign->amount_raised > 0) disabled @endif >
                <input type="number" name="year" class="form-control" placeholder="YYYY" min="2025" value="{{ old('year', $campaign->deadline_date->year) }}" @if($campaign->amount_raised > 0) disabled @endif>
            </div>
            @error('day')
                <div class="text-danger mb-1">{{ $message }}</div>
            @enderror
            @error('month')
                <div class="text-danger mb-1">{{ $message }}</div>
            @enderror
            @error('year')
                <div class="text-danger mb-4">{{ $message }}</div>
            @enderror
            
        </section>
        
        <hr>
        
        <button type="submit" class="save-changes-btn btn btn-primary d-block mx-auto my-5">
            Save changes
        </button>
    </form>

    <form id="deleteCampaignForm" action="{{ route('campaigns.delete', $campaign->id) }}" method="POST" style="display: inline;">
        @csrf
        @method('DELETE')
        <button type="button" class="delete-campaign-btn btn btn-danger">
            Delete campaign
        </button>
    </form>
</div>

@endsection