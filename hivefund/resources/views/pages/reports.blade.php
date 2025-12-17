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
        <li class="breadcrumb-item active" aria-current="page">Reports</li>
    </ol>
</nav>

<h1 class="fw-bold">Pending Reports</h1>

<hr>

@if($reports->isEmpty())
    <p>No unresolved reports at the moment.</p>
@else
<div class="card shadow-sm mt-4">
    <div class="table-wrapper">
        <div class="card-body p-0">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 22%">Campaign</th>
                        <th style="width: 18%">Reported By</th>
                        <th style="width: 30%">Message</th>
                        <th style="width: 15%">Created At</th>
                        <th style="width: 15%">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($reports as $report)
                        <tr>
                            <td class="fw-semibold">
                                @if($report->campaign)
                                    <a href="{{ route('campaigns.show', $report->campaign->id) }}" class="text-decoration-none">
                                        {{ Str::limit($report->campaign->title, 40) }}
                                    </a>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif

                            </td>

                            <td>{{ $report->user->account->name }}</td>

                            <td>{{$report->message }}</td>

                            <td>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($report->creation_date)->format('Y-m-d') }}
                                </small>
                            </td>

                            <td>
                                <form action="{{ route('reports.resolve', $report->id) }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    <select name="action" class="form-select form-select-sm w-auto">
                                        <option value="none">Keep</option>
                                        <option value="delete_campaign">Delete</option>
                                    </select>

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Resolve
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