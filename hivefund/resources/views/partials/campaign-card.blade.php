
@php
$progress = ($campaign->amount_raised / $campaign->goal) * 100;
@endphp

<section id="campaign-card-template">
    <div class="campaign-card h-100" style="max-width:19em">
        <div class="card shadow-sm mw-25 ">

            {{-- Campaign Image --}}
            <img class="campaign-card-photo card-img-top mw-10" src="{{ $campaign->first_photo_url }}" alt="Campaign image" style=" max-height:200px; object-fit: cover;">

            {{-- Card Body --}}
            <div class="card-body d-flex flex-column">
                <h5 class="card-title mb-2">
                    <a href="/campaigns/{{ $campaign->id }}" class="campaign-card-link text-decoration-none">{{ $campaign->title }}</a>
                </h5>

                <p class="campaign-card-creator text-muted small mb-2">{{ $campaign->creator }}</p>

                {{-- Progress Bar --}}
                <div class="mb-3">
                    <div class="progress">
                        <div class="campaign-card-progress progress-bar" role="progressbar" style="width:{{ $progress }}%" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $progress }}"></div>
                    </div>
                </div>

                <p class="campaign-card-raised fw-bold mt-auto">€{{ $campaign->amount_raised }} raised</p>
            </div>

        </div>
    </div>
</section>

