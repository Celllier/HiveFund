@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/create-update-form.css') }}">
@endpush

@section('content')

<div class="create-update-form container-fluid py-4">

    {{-- Breadcrumbs --}}
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Campaigns</a></li>
            <li class="breadcrumb-item"><a href="{{ route('campaigns.show', $campaign->id) }}">{{ $campaign->title }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Add update</li>
        </ol>
    </nav>

    {{-- Title --}}
    <h1 class="create-update-form-title mb-4">Add an Update</h1>

    <hr>

    {{-- Edit form --}}
    <form action="{{ route('campaign-updates.store', $campaign->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <section class="card-form my-5 card-fields">

            <label for="update_title" class="form-label fw-bold">Title</label>
            <input type="text" name="title" class="form-control mb-4" id="update_title" placeholder="Enter a title for update..." value="{{ old('title') }}">
            @error('title')
                <div class="text-danger mb-4">{{ $message }}</div>
            @enderror

            <label for="update_message" class="form-label fw-bold">Description</label>
            <textarea class="form-control mb-4" name="message" id="update_message" placeholder="Tell the news..." rows="5">{{ old('message') }}</textarea>
            @error('message')
                <div class="text-danger mb-4">{{ $message }}</div>
            @enderror

            <label for="update_photos" class="form-label fw-bold">Upload Photos</label>
            <input type="file" class="form-control" id="update_photos" name="photos[]" multiple accept="image/*">
            <small class="form-text text-muted mb-4">You can select up to 10 photos.</small>
            @error('photos')
                <div class="text-danger mb-4">{{ $message }}</div>
            @enderror

        </section>

        <hr>

        <button type="submit" class="create-update-btn btn btn-primary d-block mx-auto my-5">
            Create Update
        </button>
    </form>
</div>

@endsection