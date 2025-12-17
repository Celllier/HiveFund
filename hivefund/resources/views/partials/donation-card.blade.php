
<section class="container mb-4">
    <div class="row align-items-center g-3">

        {{-- Donor Avatar --}}
        <div class="col-auto">
            <a href="{{ route('users.show', $contribution->donor->id) }}">
                <img src="{{ $contribution->donor->profile_picture_url }}"
                    class="avatar rounded-circle"
                    alt="Donor avatar"
                    style="width: 48px; height: 48px; object-fit: cover;">
            </a>
        </div>

        {{-- Donor info --}}
        <div class="col d-flex flex-column">
            @if ($contribution->id_campaign && $contribution->campaign->status === 'deleted')
                <p class="mb-1">{{ $contribution->donor->name }} donated to a deleted Fundraiser.</p>
            @elseif ($contribution->id_campaign)
                <p class="mb-1">{{ $contribution->donor->name }} donated to <a href="/campaigns/{{ $contribution->campaign->id }}">{{ $contribution->campaign->title }}</a>.</p>
            @else
                <p class="mb-1">{{ $contribution->donor->name }} donated directly to <u>{{ $contribution->organization->account->name }}</u>.</p>
            @endif
            <p class="fw-bold mb-0">€{{ $contribution->value }}</p>
        </div>

    </div>
</section>