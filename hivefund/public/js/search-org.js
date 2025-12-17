
orgOffset = 0;
orgLimit = 10;


function addEventListenersOrganizationSearch() {
    document.querySelector('#organizations-btn').addEventListener('click', handleSwitchOrganization)
}



function handleSwitchOrganization(event) {
    const isOrg = event.target.checked;

    if (isOrg) {
        currentSearchType = 'organization';
    } else currentSearchType = 'campaign';

    toggleFilters();
    document.querySelector('#search-bar').value = "";

    if (isOrg) switchHeader("Search for Organizations", "Find Organizations by their name, description or keyword");
    else switchHeader("Search Campaigns", "Find fundraisers by title or keyword");

    updateUrlState();

    loadData(true);
}

//Helpers
function toggleFilters() {
    const filters = document.getElementById('filters');
    const clear_btn = document.getElementById('clearFilters');
    filters.classList.toggle('d-none');
    clear_btn.classList.toggle('d-none');
}

function switchHeader(newTitle, newSubTitle) {
    document.querySelector('#title').innerHTML = newTitle;
    document.querySelector('#sub-title').innerHTML = newSubTitle;
}

function switchToOrganization() {
    toggleFilters(); 
    switchHeader("Search for Organizations", "Find Organizations by their name, description or keyword");
}

function crateOrganizationCard(org) {
    const template = document.querySelector('#org-card-template');
    const article = template.content.cloneNode(true);

    article.querySelector('.org-card-photo').src = org.photo;
    article.querySelector('.org-card-link').href = `/organizations/${org.id}`;
    article.querySelector('.org-card-link').textContent = org.name;
    article.querySelector('.org-card-description').textContent = org.description;

    return article;
}




document.addEventListener('DOMContentLoaded', () => {
    normalizeCheckboxesToServer();
    addEventListenersOrganizationSearch();
});