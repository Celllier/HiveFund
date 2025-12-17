



document.addEventListener('DOMContentLoaded', () => {
    normalizeCheckboxesToServer();
    document.getElementById('recent-btn').addEventListener('click', (event) => {
        if (event.target.checked) isRecent = true;
        else isRecent = false;

        loadData(true)
    })

    document.getElementById('favorited-btn').addEventListener('click', (event) => {
        console.log('pressed favorited');
        if (event.target.checked) isFavorite = true;
        else isFavorite = false;

        loadData(true)
    })
});