<template id="org-card-template">
    <div class="card h-100 shadow-sm border-0" style="max-width:20em; max-height:15em;">
        <div class="card-body d-flex flex-column align-items-center text-center p-4">
            
            <header class="mb-3">
                <img 
                    class="org-card-photo rounded-circle border border-3 border-light shadow-sm" 
                    src="" 
                    alt="Organization Profile Image"
                    style="width: 90px; height: 90px; object-fit: cover;"
                >
            </header>
            
            <section >
                <h3 class="h5 mb-1 org-card-name">
                    <a class="org-card-link text-decoration-none text-dark fw-bold" href="">Organization name</a>
                </h3>
                
                <p class="card-text text-muted small mt-2 org-card-description">
                    A brief description or mission statement of the organization.
                </p>
                
            </section>
        </div>
    </div>
</template>