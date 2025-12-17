@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/campaign.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/campaign.js') }}" defer></script>
@endpush

@php
if (!Auth::user()) {
    $disableSupportBtn='';
}
else if (Auth::user()->isAdmin() 
        || Auth::user()->isOrganization() 
        || $campaign->user->account->id == Auth::user()->id
        || !$campaign->isOngoing()
        || Auth::user()->status !== 'active') $disableSupportBtn = 'disabled';
else $disableSupportBtn = '';
@endphp

@section('content')


<div class="campaign-page container-fluid py-4">

    {{-- Breadcrumbs --}}
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Campaigns</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $campaign->title }}</li>
        </ol>
    </nav>

    {{-- Campaign Title --}}
    <div class="d-flex align-items-center mb-3 flex-wrap">
        <h1 class="campaign-title fw-bold me-4">
            {{ $campaign->title }}
        </h1>

        @if (!$campaign->isOngoing())
            <span class="badge text-bg-secondary p-2 me-3">Closed</span>
        @endif

        @can('update', $campaign)
            <a href="{{ route('campaigns.edit', $campaign->id) }}"
            class="btn btn-outline-primary px-3 py-1">
                Edit
            </a>
        @endcan
    </div>

    <hr>

    {{-- MAIN CONTENT: 2 COLUMNS --}}
    <div class="row my-4">

        <div class="col-lg-7">
            <div id="campaign-image-gallery" class="carousel slide">

                <div class="carousel-inner">
                    @foreach($campaign->galleryUrls() as $index => $url)
                        <div class="carousel-item @if($index === 0) active @endif">
                            <img src="{{ $url }}" class="d-block w-100" alt="campaign-image">
                        </div>
                    @endforeach
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#campaign-image-gallery" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#campaign-image-gallery" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body">

                    @php
                        $progress = $campaign->goal > 0 ? ($campaign->amount_raised / $campaign->goal) * 100 : 0;
                    @endphp

                    <div class="progress mb-2">
                        <div class="progress-bar"
                             role="progressbar"
                             style="width: {{ $progress }}%">
                        </div>
                    </div>

                    <h4 class="current-raised card-title mb-5">
                        <span class="raised">{{ number_format($campaign->amount_raised, 2, ',', '.') }}€</span> 
                        of 
                        <span class="goal">{{ number_format($campaign->goal, 2, ',', '.') }}€</span> 
                        raised
                    </h4>

                    <div class="d-grid gap-2 mb-3">
                        <a class="btn btn-primary py-3 fs-5 {{ $disableSupportBtn }}" href="{{ route('campaign.donate', $campaign->id) }}">Donate</a>
                        <button class="btn btn-outline-secondary {{ $disableSupportBtn }}">Share</button>

                        @php
                            $isFavorited = Auth::check() && $campaign->favoritedByUsers->contains(Auth::id());
                        @endphp
                        <form action="{{ $isFavorited 
                                ? route('campaigns.unfavorite', $campaign->id) 
                                : route('campaigns.favorite', $campaign->id) }}" method="POST" class="w-100">
                            @csrf
                            @if($isFavorited)
                                @method('DELETE')
                            @endif
                            <button type="submit" class="btn {{ $isFavorited ? 'btn-danger' : 'btn-outline-danger' }} {{ $disableSupportBtn }} w-100">
                                ❤ Favorite
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        </div>        
    </div>

    <hr>

    {{-- Campaign dates --}}
    <section class="campaign-creation-deadline my-4">
        <p class="mb-1">Created at {{ $campaign->creation_date->format('M d, Y') }}</p>
        <p>Finishes at {{ $campaign->deadline_date->format('M d, Y') }}</p>
    </section>

    <hr>

    {{-- Campaign description --}}
    <section class="campaign-description my-4">
        <p>{{ $campaign->description }}</p>
    </section>

    <hr>

    {{-- Campaign beneficiaries --}}
    <section class="campaign-beneficiaries mt-5 mb-4">
        <h2 class="campaign-creator-title mb-4">Beneficiaries</h2>

        <div class="row g-3 align-items-center campaign-info">

            <!-- Creator -->
            <a href="{{ route('users.show', $campaign->user->id) }}"
            class="creator-side col-12 col-md-3 d-flex align-items-center text-decoration-none text-dark">

                <img 
                    src="{{ $campaign->user->account->profile_picture_url }}" 
                    alt="Creator Avatar" 
                    class="rounded me-2 object-fit-cover"
                    width="70"
                    height="70"
                >

                <div>
                    <h5 class="creator-name mb-1">{{ $campaign->user->account->name ?? 'Unknown' }}</h5>
                    <small class="text-muted mb-1">Creator</small>
                </div>
            </a>

            @if($campaign->organization)
                <!-- Arrow -->
                <div class="creator-arrow col-12 col-md-2 text-center my-2 my-md-0">
                    <span class="material-symbols-outlined text-muted">arrow_forward</span>
                </div>

                <!-- Organization -->
                <a href="{{ route('organizations.show', $campaign->organization->id) }}"
                class="organization-side col-12 col-md-3 d-flex align-items-center text-decoration-none text-dark">

                    <img 
                        src="{{ $campaign->organization->account->profile_picture_url }}" 
                        alt="Organization Avatar" 
                        class="rounded me-2 object-fit-cover"
                        width="70"
                        height="70"
                    >

                    <div>
                        <h5 class="organization-name mb-1">{{ $campaign->organization->account->name }}</h5>
                        <small class="text-muted mb-1">Organization</small>
                    </div>
                </a>
            @endif

        </div>
    </section>



    <hr>

    {{-- Campaign updates --}}
    <section class="campaign-updates mt-5 mb-4">

        <div class="d-flex align-items-center mb-3">
            <h2 class="campaign-updates-title me-4">Campaign Updates</h1>

            @if ($campaign->amount_raised > 0)
                @can('update', $campaign)
                    <a href="{{ route('campaign-updates.create', $campaign->id) }}"
                    class="btn btn-outline-primary px-3 py-1">
                        Add New Update
                    </a>
                @endcan
            @endif
        </div>

        <div class="list-group">
            @foreach($campaign->updates as $update)
                <div class="list-group-item mb-3 border rounded">
                    <h5 class="campaign-update-title mt-3 mb-1">{{ $update->title }}</h5>
                    <small class="campaign-update-date mb-1 text-muted">
                        {{ $update->update_date->format('M d, Y') }}
                    </small>
                    <p class="campaign-update-message mb-3">{{ $update->message }}</p>


                    @if($update->photos->isNotEmpty())
                        <div class="update-images-slider d-flex overflow-auto gap-3 mb-3">
                            @foreach($update->galleryUrls() as $index => $url)
                                <img src="{{ $url }}" class="img-fluid rounded object-fit-cover" alt="update-photo">
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
    </section>

    <hr>

    {{-- Comments --}}
    <section class="comments mt-5 mb-3">
        <h2 class="comments-title mb-4">Comments</h2>

        <div class="list-group">

            @if(session('error'))
                <div class= "alert alert-danger">{{ session('error') }}</div>
            @endif

            <!-- Add comment form -->
            @can('create', [App\Models\Comment::class, $campaign])
                <form action="{{ route('comments.store', ['id' => $campaign->id]) }}" method="POST">
                    @csrf
                    <div class="comment-form list-group-item border rounded d-flex align-items-start justify-content-between">
                        <img src="{{ Auth::user()->profile_picture_url }}" alt="user-avatar" class="rounded me-4 object-fit-cover" width="50" height="50">
                        <div class="flex-grow-1">
                            <textarea id="commentInput" name="message" class="form-control border-0 border-bottom rounded-0 p-0" placeholder="Add a comment" rows="1"></textarea>

                            <div id="commentActions" class="mt-2 d-none">
                                <button id="cancelBtn" type="button" class="btn btn-sm btn-outline-secondary me-2">Cancel</button>
                                <button id="submitBtn" type="submit" class="btn btn-sm btn-primary">Comment</button>
                            </div>
                        </div>
                    </div>
                </form>
            @endcan
        </div>
    </section>


    @foreach($campaign->comments as $comment)
        @if(!$comment->is_deleted)
            <div class="list-group-item mb-3 border rounded comment-item">
                <div class="d-flex align-items-start">
                    <img src="{{ $comment->user->account->profile_picture_url }}" alt="user-avatar" class="rounded me-4 comment-avatar object-fit-cover" width="50" height="50">

                    <div class= "flex-grow-1 comment-text-content">
                        <strong class="comment-author"> {{ $comment->user->account->name }}</strong>
                        <small class="text-muted d-block mb-1">{{ $comment->creation_date->format('M d, Y') }}</small>
                        <p class="comment-message">{{ $comment->message }}</p>
                    </div>

                    @can('delete', $comment)
                        <form action= "{{ route('comments.destroy', $comment->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-link text-danger">
                                <span class="material-symbols-outlined">delete</span>
                            </button>                  
                        </form>
                    @endcan


                </div>
            </div>
        @endif
    @endforeach 

    <hr>

    @can('create', [\App\Models\Report::class, $campaign])
    <section class="report-make d-flex align-items-center my-4">
        <button id="report-btn" class="btn d-flex align-items-center p-0 gap-2">
            <span class="material-symbols-outlined">flag</span>
            <span class="report-label">Report campaign</span>
        </button>
    </section>

    <hr>
    @endcan

    <!-- Hidden form -->
    <form id="report-form" action="{{ route('reports.store') }}" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="id_campaign" value="{{ $campaign->id }}">

        <div class="mb-3">
            <label for="report-message" class="form-label">Why are you reporting this campaign?</label>
            <textarea id="report-message" name="message" class="form-control" rows="3" required>{{ old('message') }}</textarea>

            @error('message')
                <div class="text-danger mb-2">{{ $message }}</div>
            @enderror

            @error('id_campaign')
                <div class="text-danger mb-2">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-danger">Submit Report</button>
    </form>
    
    <button id="back-to-top" class="btn btn-primary" title="Back to top">
        <span class="material-symbols-outlined">keyboard_arrow_up</span>
        <span class="back-to-top-label">Donate now</span>
    </button>

</div>

@endsection
