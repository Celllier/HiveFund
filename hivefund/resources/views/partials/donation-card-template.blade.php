
<template id="donation-card-template" class="container mb-4">
    <div class="row align-items-center g-3 mt-2">

        <div class="col-auto">
            <a class="donation-contributor-link" href="">
                <img src=""
                    class="donation-avatar avatar rounded-circle"
                    alt="Donor avatar"
                    style="width: 48px; height: 48px; object-fit: cover;">
            </a>
        </div>

        <div class="col d-flex flex-column">
            <p class="donation-campaign mb-1">contributor donated to <a class="donation-campaign-link" href="">campaign title</a>.</p>
            <p class="donation-direct mb-1">contributor donated directly to <u>org name</u>.</p>
            <p class="donation-value fw-bold mb-0">€ value</p>
        </div>

    </div>
</template>