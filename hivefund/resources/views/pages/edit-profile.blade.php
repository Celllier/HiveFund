@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{asset('css/edit-profile-form.css')}}">
@endpush

@section('title', 'Edit Profile')

@section('content')


<div class="edit-profile-form container-fluid py-4">

    {{-- Breadcrumbs --}}
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('users.show', ['id' => Auth::id()]) }}">{{ $account->name }}'s Profile</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Profile</li>

        </ol>
    </nav>

    {{-- Title --}}
    <h1 class="edit-profile-title fw-bold md-4">{{ $account->name }}'s Profile Edit</h1>

    <hr>


    {{-- Edit Form --}}

    <form action="{{ route('profile.update', ['id' => $account->id]) }}" method="POST" enctype="multipart/form-data">

    @csrf
        @method('PUT')
    
        {{-- Profile Picture --}}
        <section class="card-form my-5 card-fields">
            <label for="profile_picture" class="form-label fw-bold">Profile Picture</label>
            <div class="mb-4">
                <img src="{{ $account->profile_picture_url }}" alt="Profile Picture" class="profile-picture-preview mb-3" style="width:100px; height: 100px; object-fit: cover;">
                <input type="file" class="form-control" name="profile_picture" id="profile_picture" accept="image/*">
                @error('profile_picture')
                    <div class="text-danger mb-1">{{ $message }}</div>
                @enderror

            </div>
        </section>


        {{-- Name --}}
        <section class="card-form my-5 card-fields">
            <label for="name" class="form-label fw-bold">Name</label>
            <input type="text" class="form-control mb-4" name="name" id="name" value="{{ old('name', $account->name) }}">
            @error('name')
                <div class="text-danger mb-1">{{ $message }}</div>
            @enderror

        </section>

        {{-- Email --}}
        <section class="card-form my-5 card-fields">
            <label for="email" class="form-label fw-bold">Email</label>
            <input type="email" class="form-control mb-4" name="email" id="email" value="{{ old('email', $account->email) }}">
            @error('email')
                <div class="text-danger mb-1">{{ $message }}</div>
            @enderror

        </section>

        {{-- Description --}}
        <section class="card-form my-5 card-fields">
            <label for="description" class="form-label fw-bold">Description</label>
            <textarea class="form-control mb-4" name="description" id="description" rows="5">{{ old('description', $account->description) }}</textarea>
            @error('description')
                <div class="text-danger mb-1">{{ $message }}</div>
            @enderror

        </section>
        

        {{-- Date of Birth --}}
        <section class="card-form my-5 card-fields">
            <label for="date_of_birth" class="form-label fw-bold">Date of Birth</label>
            <input type="date" class="form-control mb-4" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth', $user?->date_of_birth?->format('Y-m-d') ?? '') }}">
            @error('date_of_birth')
                <div class="text-danger mb-1">{{ $message }}</div>
            @enderror

        </section>


        {{-- Current Password --}}
        <section class="card-form my-5 card-fields">
            <label for="password" class="form-label fw-bold">Password</label>
            <input type="password" class="form-control mb-4" name="password" id="password" placeholder="Enter current password">
            @error('password')
                <div class="text-danger mb-1">{{ $message }}</div>
            @enderror

        </section>


        {{-- New Password --}}
        <section class="card-form my-5 card-fields">
            <label for="new_password" class="form-label fw-bold">New Password</label>
            <input type="password" class="form-control mb-4" name="new_password" id="new_password" placeholder="Enter new password">
            @error('new_password')
                <div class="text-danger mb-1">{{ $message }}</div>
            @enderror

        </section>

        {{-- New Password Confirmation --}}
        <section class="card-form my-5 card-fields">
            <label for="new_password_confirmation" class="form-label fw-bold">Confirm New Password</label>
            <input type="password" class="form-control mb-4" name="new_password_confirmation" id="new_password_confirmation" placeholder="Confirm new password">
            @error('new_password')
                <div class="text-danger mb-1">{{ $message }}</div>
            @enderror

        </section>

        <hr>

        <button type="submit" class="save-changes-btn btn btn-primary d-block mx-auto my-5">
            Save changes
        </button>
    </form>


</div>
@endsection