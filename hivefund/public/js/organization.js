
associatedOffset = 0;
associatedLimit = 4;

function addEventListenersOrganization() {
    document.querySelector("#nextAssociated").addEventListener('click', pressNextAssociated);
    document.querySelector("#prevAssociated").addEventListener('click', pressPrevAssociated);
}


function pressNextAssociated(event) {
    event.preventDefault();
    associatedOffset += associatedLimit;
    loadAssociated();
}

function pressPrevAssociated(event) {
    event.preventDefault();
    associatedOffset -= associatedLimit;
    loadAssociated();
}



function loadAssociated() {
    const id = document.querySelector('#id_org').value;
    const status = document.querySelector('#status');

    let url = `/api/organizations/${id}/campaigns?offset=${associatedOffset}&limit=${associatedLimit}`;

    if (status !== null) {
        url += `&status=${status.value}`;
    }

    sendAjaxRequest('GET', url, null, loadAssociatedHandler);
}


function disableButtons(has_more) {
    const next_btn = document.querySelector('#nextAssociated');
    const prev_btn = document.querySelector('#prevAssociated');

    if (associatedOffset < associatedLimit) {
        prev_btn.classList.add('disabled');
    } else {
        prev_btn.classList.remove('disabled');
    }

    if (!has_more) {
        next_btn.classList.add('disabled');
    } else {
        next_btn.classList.remove('disabled');
    }
}


function loadAssociatedHandler(response) {
    const campaigns = response.campaigns;
    const results = document.querySelector('#results');
    
    disableButtons(response.has_more);
    results.innerHTML = "";
    campaigns.forEach(campaign => {
        const new_campaign = createCampaign(campaign);
        results.appendChild(new_campaign);
    })
}




document.addEventListener('DOMContentLoaded', () => {
    normalizeCheckboxesToServer();
    addEventListenersOrganization();
    loadAssociated();
});