console.log("loaded script")

currentSearchType = 'campaign';
limit = 10;
offset = 0;
isLoading = false;

//filtering
category = null;
created_after = null;
min_goal = null;
max_goal = null;

//ordering
isRecent = null;
isFavorite = null;

function addEventListenersIndex() {
    window.addEventListener('scroll', infiniteScrollListener)
}

function infiniteScrollListener(event) {
    const bottom = window.innerHeight + window.scrollY >= document.body.offsetHeight - 300;
    if (bottom && !isLoading) {
        loadData(false);
    }
}


function loadData(isReset = false) {
    if (isReset) {
        offset = 0;
        orgOffset = 0;
        isLoading = false;
        hideEmptyMessage();
        document.querySelector('#results').innerHTML = '';
        window.addEventListener('scroll', infiniteScrollListener);
    }

    if (isLoading) return;
    isLoading = true;


    let url = "";
    if (currentSearchType == 'campaign') {
        url = buildCampaignSearchURL();
    } else {
        url = buildOrgSearchURL();
    }

    console.log(`Loading ${currentSearchType}s...`);

    sendAjaxRequest('GET', url, null, (data) => handleResponse(data, isReset));

}



function handleResponse(data, isReset) {
    isLoading = false;
    results = document.querySelector('#results');
    if (currentSearchType == "campaign") offset += data.length;
    else orgOffset += data.length;

    if (data.length === 0) {
        window.removeEventListener('scroll', infiniteScrollListener); // Stop listening
        showEmptyMessage();
        return;
    }

    data.forEach(item => {
        let card;
        if (currentSearchType === 'campaign') {
            card = createCampaign(item); 
        } else {
            card = crateOrganizationCard(item)
        }
        results.appendChild(card);   // TEMP
    });
}




function showEmptyMessage() {
    document.querySelector('#noResultsCampaign').classList.remove('d-none');
}

function hideEmptyMessage() {
    document.querySelector('#noResultsCampaign').classList.add('d-none');
}


document.addEventListener('DOMContentLoaded', () => {
    normalizeCheckboxesToServer();
    addEventListenersIndex();
    //clearFilters();
    
    const params = new URLSearchParams(window.location.search);
    q = params.get('q');
    if (q === null) q = ""


    const orgBtn = document.querySelector('#organizations-btn');
    const type = params.get('type');

    if (type === 'organization') {
        console.log('Restoring Organization Mode...');
        currentSearchType = 'organization';        
        orgBtn.checked = true;

        switchToOrganization();
    }

    document.querySelector('#search-bar').value = q;
    console.log("ran this")
    loadData(true);

});

// Also re-run normalization when restoring from bfcache (back/forward navigation)
window.addEventListener('pageshow', normalizeCheckboxesToServer);