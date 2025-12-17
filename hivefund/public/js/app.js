/**
 * Attach all event listeners to existing DOM elements.
 * Called once when the page loads.
 */
function addEventListeners() {
      document.querySelector('#search-form').addEventListener('submit', submitSearch);
}
  

function buildCampaignSearchURL() {
  const q = document.querySelector('#search-bar').value;
  //const status = null;
  //if (document.querySelector('#status')) {
  //  status = document.querySelector('#status').value;
  //}

  let url = `/api/campaigns?q=${q}&offset=${offset}&limit=${limit}`;
  if (category !== null) {
    url += `&category=${category}`;
  }
  if (created_after !== null) {
    url += `&created_after=${created_after}`;
  }
  if(min_goal !== null) {
    url += `&min_goal=${min_goal}`;
  }
  if(max_goal !== null) {
    url += `&max_goal=${max_goal}`;
  }
  if (isRecent) {
    url += `&recent=true`
  }
  if (isFavorite) {
    url += `&favorite=true`
  }
  //if (status) {
  //  url += 
  //}
  return url;
}


function buildOrgSearchURL() {
  const q = document.querySelector('#search-bar').value;
  let url = `/api/organizations?q=${q}&offset=${orgOffset}&limit=${orgLimit}`;
  if (isRecent) {
    url += `&recent=true`
  }
  if (isFavorite) {
    url += `&favorite=true`
  }
  return url;
} 



function createCampaign(campaign) {
    const template = document.querySelector('#campaign-card-template');
    const article = template.content.cloneNode(true);

    article.querySelector('.campaign-card-photo').src = campaign.photo;
    article.querySelector('.campaign-card-link').textContent = campaign.title;
    article.querySelector('.campaign-card-link').href = `/campaigns/${campaign.id}`;

    if (campaign.status == 'completed') {
      article.querySelector('.campaign-card-badge').classList.remove('d-none');
    }

    article.querySelector('.campaign-card-creator').textContent = `by ${campaign.creator}`;

    const progress = (campaign.amount_raised / campaign.goal) * 100;
    const progressBar = article.querySelector('.campaign-card-progress');
    progressBar.style.width = progress + '%';
    progressBar.setAttribute('aria-valuenow', progress);
    progressBar.setAttribute('aria-valuemin', 0);
    progressBar.setAttribute('aria-valuemax', 100);

    article.querySelector('.campaign-card-raised').textContent =
        `${campaign.amount_raised}€ raised`;

    article.querySelector('.campaign-card-favorites').textContent = campaign.favorites;

    return article;
}


function submitSearch(event) {
    console.log("submited form")
    event.preventDefault();

    if (window.location.pathname !== '/') {
      console.log('not in index page')
      const q = document.querySelector('#search-bar').value;
      window.location.href = `/?q=${encodeURIComponent(q)}`;
      return;
    }

    updateUrlState();

    loadData(true);
} 


function updateUrlState() {
    const params = new URLSearchParams(window.location.search);
    const q = document.querySelector('#search-bar').value;

    if (q) params.set('q', q);
    else params.delete('q');

    if (currentSearchType === 'organization') {
        params.set('type', 'organization');
    } else {
        params.delete('type');
    }

    const newUrl = `${window.location.pathname}?${params.toString()}`;

    window.history.pushState({path: newUrl}, '', newUrl);
}

/**
 * Encode a data object into URL-encoded form data.
 * Example: {a: 1, b: 2} → "a=1&b=2"
 */
function encodeForAjax(data) {
  return data ? new URLSearchParams(data).toString() : null;
}
  
/**
 * Send an AJAX request using the Fetch API.
 * Handles CSRF tokens and common headers.
 */
async function sendAjaxRequest(method, url, data, handler) {
  try {
    const response = await fetch(url, {
      method,
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: data ? encodeForAjax(data) : null,
    });

    if (!response.ok) {
      // If the server returns an error, refresh the page as fallback
      //window.location = '/';
      return;
    }

    // Parse JSON response and pass it to the handler
    const json = await response.json();
    handler(json);
  } catch (err) {
    console.error('Request failed:', err);
    //window.location = '/';
  }
}

/**
 * Normalize checkboxes to their default state after page load
 * (fixes back/forward navigation restoring wrong state).
 */
function normalizeCheckboxesToServer() {
  document.querySelectorAll('li.item input[type=checkbox]')
    .forEach(cb => cb.checked = cb.defaultChecked);
}

// Run setup when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
  normalizeCheckboxesToServer();
  addEventListeners();
});

// Also re-run normalization when restoring from bfcache (back/forward navigation)
window.addEventListener('pageshow', normalizeCheckboxesToServer);
  