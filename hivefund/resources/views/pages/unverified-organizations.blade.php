@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-tables.css') }}">
@endpush

@extends('layouts.app')

@section('content')

{{-- Breadcrumbs --}}
<nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Unverified Organizations</li>
    </ol>
</nav>

<h1 class="fw-bold">Unverified Organizations</h1>

<hr>

@if($unverifiedOrgs->isEmpty())
    <p>No unverified organizations at the moment.</p>
@else
<div class="card shadow-sm mt-4">
    <div class="table-wrapper">
        <div class="card-body p-0">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 25%;">Organization</th>
                        <th style="width: 15%;">Registration Number</th>
                        <th style="width: 30%;">Contact Email</th>
                        <th style="width: 15%;">Established Year</th>
                        <th style="width: 15%;">Action</th> 
                    </tr>
                </thead>

                <tbody>
                    @foreach($unverifiedOrgs as $org)
                        <tr>
                            <td class="fw-semibold">
                                <a href="{{ route('organizations.show', $org->id) }}" class="text-decoration-none">
                                    {{ Str::limit($org->account->name, 40) }}
                                </a>
                            </td>

                            <td>{{ $org->registration_number }}</td>

                            <td>{{$org->contact_email }}</td>

                            <td>{{ $org->established_year }}</td>

                            <td>
                                <form action="{{ route('unverified-organizations.verify', $org->id) }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">
                                        Verify
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endif

@endsection