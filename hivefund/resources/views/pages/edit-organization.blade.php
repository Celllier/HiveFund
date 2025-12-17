@extends('layouts.app')


@section('content')

<article class="container mt-4" style="max-width:40em;">
    <header class="mx-auto">
        <h2 class="text-center">Update {{ $account->name }}'s details.</h2>
    </header>

    {{-- Problem here with POST --}}
    <form id="updateForm" class="mx-auto" action="{{ route('organizations.update', ['id' => $account->id]) }}" method="POST" enctype="multipart/form-data" >
    @method('PUT')
    @csrf

    {{-- Profile Picture --}}
    <section class="my-5">
        <label for="profile_picture" class="form-label fw-bold">Profile Picture</label>
        <div class="mb-4">
            <img src="{{ $account->profile_picture_url }}" alt="Profile Picture" class="profile-picture-preview mb-3" style="width:100px; height: 100px; object-fit: cover;">
            <input type="file" class="form-control" name="profile_picture" id="profile_picture">
            @error('profile_picture')
                <div class="text-danger mb-1">{{ $message }}</div>
            @enderror
        </div>
    </section>


    {{-- Name --}}
    <section class=" my-5">
        <label for="name" class="form-label fw-bold">Name</label>
        <input type="text" class="form-control mb-4" name="name" id="name" value="{{ old('name', $account->name) }}" required>
        @error('name')
            <div class="text-danger mb-1">{{ $message }}</div>
        @enderror
    </section>


    {{-- Email --}}
    <section class=" my-5">
        <label for="email" class="form-label fw-bold">Email</label>
        <input type="email" class="form-control mb-4" name="email" id="email" value="{{ old('email', $account->email) }}" required>
        @error('email')
            <div class="text-danger mb-1">{{ $message }}</div>
        @enderror

    </section>

    {{-- Description --}}
    <section class=" my-5">
        <label for="description" class="form-label fw-bold">Description</label>
        <textarea class="form-control mb-4" name="description" id="description" rows="5">{{ old('description', $account->description) }}</textarea>
        @error('description')
            <div class="text-danger mb-1">{{ $message }}</div>
        @enderror
    </section>


    <section class=" my-5">
        <label for="contact_email" class="form-label fw-bold">Contact E-Mail Address</label>
        <input id="contact_email" type="email" name="contact_email" class="form-control" value="{{ old('contact_email', $org->contact_email) }}" required inputmode="email" placeholder="Enter contact email">
        @error('contact_email')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </section>

    <section class=" my-5">
        <label for="registration_number" class="form-label fw-bold">Registration Number (EIN, NIPC)</label>
        <input id="registration_number" type="text" name="registration_number" class="form-control" value="{{ old('registration_number', $org->registration_number) }}" disabled autocomplete="registration_number" placeholder="Enter registration number (EIN, NIPC)">
    </section>


    <section class=" my-5">
        <label for="established_year" class="form-label fw-bold">Established Year</label>
        <input id="established_year" type="number" name="established_year" class="form-control" value="{{ old('established_year', $org->established_year) }}" required min="1801" max="2026" autocomplete="established_year" placeholder="Enter established year">
        @error('established_year')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </section>

    <section class=" my-5">
        <label for="address" class="form-label fw-bold">Address (optional)</label>
        <input id="address" type="text" name="address" class="form-control" value="{{ old('address', $org->address) }}" autocomplete="address" placeholder="Enter address (optional)">
        @error('address')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </section>

    </form>

    <div class="d-flex justify-content-between mx-auto">  
        <button type="submit" form="deleteForm" class="btn btn-lg btn-outline-danger d-block mx-auto my-5 fw-bolder">
            Delete Organization
        </button>
        <button type="submit" form="updateForm" class="btn btn-lg btn-primary d-block mx-auto my-5 fw-bolder">Save changes</button>
    </div>
    
    <form id="deleteForm" action="{{ route('organizations.delete', ['id' => $org->id]) }}" method="POST"
    onsubmit="return confirm('Are you sure you want to delete {{ $account->name }}?')">
    @csrf
    @method('DELETE')
    </form>

</article>

@endsection 