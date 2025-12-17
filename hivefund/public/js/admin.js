console.log("loaded admin script")


userOffset = 0;
userLimit = 10;

function addEventListenersAdmin() {
    document.querySelector('#user-search-form').addEventListener('submit', (event) => {
        event.preventDefault();
        sendSearchUser(event);
    })

    document.querySelector('#load-more').addEventListener('click', loadMoreUsers);

    document.querySelector('#most-recent').addEventListener('click', mostRecentUsers);
}


function sendSearchUser(event) {
  event.preventDefault();
  userOffset = 0;
  const q = document.querySelector('#user-search').value;
  console.log("sending request");
  sendAjaxRequest('GET', `/admin/users/?q=${q}&offset=${userOffset}&limit=${userLimit}`, null, userSearchHandler);
}



function userSearchHandler(users) {
    document.querySelector('#results').innerHTML='';
    userOffset += users.length;
    users.forEach(user => {
        const user_card = createUserCard(user);

        const results = document.querySelector('#results');
        results.appendChild(user_card);
        }
    )
    toggleLoadButton(users.length);
}


function createUserCard(user) {
    const template = document.querySelector('#user-card-template');
    const article = template.content.cloneNode(true);

    article.querySelector('.user-card-photo').src = user.photo;
    article.querySelector('.user-card-link').href = `/users/${user.id}`;
    article.querySelector('.user-card-link').textContent = user.name;

    return article;
}


function loadMoreUsers() {
    const q = document.querySelector('#user-search').value;
    sendAjaxRequest('GET', `/admin/users/?q=${q}&offset=${userOffset}&limit=${userLimit}`, null, loadMoreUsershHandler);
}   

function loadMoreUsershHandler(users) {
    const results = document.querySelector('#results');

    users.forEach(user => {
        results.appendChild(createUserCard(user));
    });

    userOffset += users.length;
    toggleLoadButton(users.length);
}

function toggleLoadButton(length) {
    const loadMoreBtn = document.querySelector('#load-more');
    if (length < userLimit) {
        loadMoreBtn.classList.add('d-none');
    } else {
        loadMoreBtn.classList.remove('d-none');
    }
}

function mostRecentUsers(event) {
    event.preventDefault();
    document.querySelector('#results').innerHTML='';
    document.querySelector('#user-search').value='';
    userOffset = 0;
    sendAjaxRequest('GET', `/admin/users/?offset=${userOffset}&limit=${userLimit}`, null, loadMoreUsershHandler);
}


document.addEventListener('DOMContentLoaded', () => {
    normalizeCheckboxesToServer();
    addEventListenersAdmin();

    sendAjaxRequest('GET', `/admin/users/?offset=${userOffset}&limit=${userLimit}`, null, loadMoreUsershHandler);
});

// Also re-run normalization when restoring from bfcache (back/forward navigation)
window.addEventListener('pageshow', normalizeCheckboxesToServer);