
donationOffset = 0;
donationLimit = 5;


function pressNextDonation(event) {
    event.preventDefault();
    donationOffset += donationLimit;
    loadDonations();
}

function pressPrevDonation(event) {
    event.preventDefault();
    donationOffset -= donationLimit;
    loadDonations();
}


function loadDonations() {
    const id = document.querySelector('#id_org').value;
    let url = `/api/organizations/${id}/contributions?offset=${donationOffset}&limit=${donationLimit}`;
    sendAjaxRequest('GET', url, null, loadDonationsHandler);
}


function disableDonationButtons(has_more) {
    const next_btn = document.querySelector('#nextDonation');
    const prev_btn = document.querySelector('#prevDonation');

    if (donationOffset < donationLimit) {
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


function loadDonationsHandler(response) {
    console.log("response fetched")
    donations = response.donations;
    const results = document.querySelector('#donations');

    disableDonationButtons(response.has_more);
    results.innerHTML = '';
    donations.forEach(donation => {
        const donation_card = createDonation(donation);
        results.appendChild(donation_card);
    })
}


function createDonation(donation) {
    const template = document.querySelector('#donation-card-template');
    const article = template.content.cloneNode(true);

    article.querySelector('.donation-avatar').src = donation.donor_photo;
    article.querySelector('.donation-contributor-link').href = `/users/${donation.donor_id}`;
    article.querySelector('.donation-avatar').src = donation.donor_photo;

    article.querySelector('.donation-value').textContent = `€ ${donation.value}`

    const campaignP = article.querySelector('.donation-campaign');
    const directP = article.querySelector('.donation-direct');
    const org_name = document.getElementById('org_name').value;

    if (donation.campaign_id !== null) {
        campaignP.innerHTML = `${donation.donor_name} donated to <a class="donation-campaign-link" href="/campaigns/${donation.id_campaign}">${donation.campaign_title}</a>.`;        
        directP.style.display = 'none';
        
    } else {
        directP.innerHTML = `${donation.donor_name} donated directly to <u>${org_name}</u>.`;
        campaignP.style.display = 'none';
    }
    return article
}


document.addEventListener('DOMContentLoaded', () => {
    normalizeCheckboxesToServer();
    document.querySelector("#nextDonation").addEventListener('click', pressNextDonation);
    document.querySelector("#prevDonation").addEventListener('click', pressPrevDonation);
    loadDonations();
});