
<template id="campaign-card-template">
    <div class="campaign-card" style="max-width:19em">
        <div class="card shadow-sm h-100 mw-25">

            {{-- Campaign Image --}}
            <img class="campaign-card-photo card-img-top mw-10" src="" alt="Campaign image" style=" max-height:200px; object-fit: cover;">

            {{-- Card Body --}}
            <div class="card-body d-flex flex-column">
                <h5 class="card-title mb-2">
                    <a class="campaign-card-link text-decoration-none me-2"></a>
                    <span class="campaign-card-badge d-none badge rounded-pill text-bg-secondary">Closed</span>
                </h5>

                <p class="campaign-card-creator text-muted small mb-2"></p>

                {{-- Progress Bar --}}
                <div class="mb-3">
                    <div class="progress">
                        <div class="campaign-card-progress progress-bar" role="progressbar" style="width:0%"></div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <p class="campaign-card-raised fw-bold mt-auto"></p>
                    <div class="d-flex align-items-center mb-3">
                        <p class="campaign-card-favorites text-muted mb-0 me-2">Amount of likes</p>
                        <i class="fa-regular fa-heart me-1"></i>
                    </div>
                </div>  
            </div>

        </div>
    </div>
</template>