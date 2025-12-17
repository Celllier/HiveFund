@extends('layouts.app')

@push('scripts')
<script src="{{ asset('js/notifications.js') }}" defer></script>
@endpush

@section('content')
<div class="container-fluid py-4" style="padding-left: 4rem; padding-right: 4rem;">

    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ Auth::user()->name }}'s Notifications</li>

        </ol>
    </nav>

    <h1 class="notifications-title fw-bold">Your Notifications</h1>

    <hr>

    @if($notifications->isEmpty())
        <p class="text-muted">You have no notifications.</p>
    @else
        <div class="list-group my-4">
            @foreach($notifications as $notification)
                <div class="list-group-item mb-3 border rounded shadow-sm">
                    <div class="d-flex justify-content-between">
                        <div>
                            @if($notification->commentNotification)
                                @php 
                                    $isRead = $notification->commentNotification->is_read;
                                    $type = 'comment';
                                @endphp
                            @elseif($notification->contributionNotification)
                                @php 
                                    $isRead = $notification->contributionNotification->is_read; 
                                    $type = 'contribution';
                                @endphp
                            @elseif($notification->goalReachedNotification)
                                @php 
                                    $isRead = $notification->goalReachedNotification->users->contains(fn($u) => $u->id == Auth::user()->id && $u->pivot->is_read);
                                    $type = 'goal'; 
                                @endphp
                            @elseif($notification->favoriteNewNotification)
                                @php 
                                    $isRead = $notification->favoriteNewNotification->users->contains(fn($u) => $u->id == Auth::user()->id && $u->pivot->is_read); 
                                    $type = 'favorite';
                                @endphp
                            @elseif($notification->campaignUpdateNotification)
                                @php 
                                    $isRead = $notification->campaignUpdateNotification->users->contains(fn($u) => $u->id == Auth::user()->id && $u->pivot->is_read); 
                                    $type = 'update';
                                @endphp
                            @elseif($notification->reportNotification)
                                @php 
                                    $isRead = $notification->reportNotification->admins->contains(fn($a) => $a->id == Auth::user()->id && $a->pivot->is_read); 
                                    $type = 'report';
                                @endphp
                            @elseif($notification->verificationNotification)
                                @php 
                                    $isRead = $notification->verificationNotification->is_read; 
                                    $type = 'verification';
                                @endphp
                            @endif

                            @php
                                $collapseId = 'notificationMsg' . $notification->id;
                            @endphp
                        
                            <div class="notification-item" data-id="{{ $notification->id }}" data-type="{{ $type }}">
                                <h5 class="mt-2">
                                    <a class="text-dark text-decoration-none fw-bold" 
                                    data-bs-toggle="collapse" 
                                    href="#{{ $collapseId }}" 
                                    role="button" 
                                    aria-expanded="false" 
                                    aria-controls="{{ $collapseId }}"
                                    style="overflow-wrap: break-word; word-break: break-word;">
                                        {{ $notification->title ?? 'No title' }}
                                        <span class="badge {{ $isRead ? 'bg-success' : 'bg-warning text-dark' }}">
                                            {{ $isRead ? 'Read' : 'Unread' }}
                                        </span>
                                    </a>
                                </h5>

                                <div class="collapse" id="{{ $collapseId }}" style="overflow-wrap: break-word; word-break: break-word;">
                                    <p>{{ $notification->message ?? 'No content' }}</p>
                                </div>
                            </div>                       

                        </div>

                        <div class="text-muted small mt-2 mt-md-0 text-md-end flex-shrink-0">
                            {{ $notification->sent_date?->format('M d, Y') }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
