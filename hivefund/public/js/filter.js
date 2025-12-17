


function addEventListenersFilter() {
    document.querySelector('#categoryFilter').addEventListener('input', filterCategories)
    document.querySelector('#dateFilter').addEventListener('input', filterDate)
    document.querySelector('#minGoalFilter').addEventListener('blur', filterMinGoal)
    document.querySelector('#maxGoalFilter').addEventListener('blur', filterMaxGoal)
    document.querySelector('#clearFilters').addEventListener('click', (event) => {
        event.preventDefault();
        clearFilters();
        loadData(true);
    })
}



function filterCategories(event) {
    event.preventDefault();
    const select = document.querySelector('#categoryFilter');
    const selected = select.options[select.selectedIndex]
    console.log(selected.value);
    console.log(selected.dataset.id);
    const category_id = selected.dataset.id;
    
    if (selected.value == "") {  
        category = null;
    } else category = category_id;

    loadData(true);
}


function filterDate(event) {
    event.preventDefault();
    const input = document.querySelector('#dateFilter');
    const date = input.value;
    console.log(input.value);

    if (date == "") {
        created_after = null;
    } else created_after = date;

    loadData(true);
}



function validateGoalInvariant() {
    if (min_goal !== null && max_goal !== null) {
        const min = parseFloat(min_goal);
        const max = parseFloat(max_goal);
        if (max < min) {
            max_goal = min_goal;
            document.querySelector('#maxGoalFilter').value = max_goal;
        }
    }
}

function filterMinGoal(event) {
    event.preventDefault();
    const input = document.querySelector('#minGoalFilter');
    const value = input.value;
    
    if (value == "") {
        min_goal = null;
    } else min_goal = value;

    validateGoalInvariant();

    loadData(true);
}


function filterMaxGoal(event) {
    event.preventDefault();
    const input = document.querySelector('#maxGoalFilter');
    const value = input.value;

    if (value == "") {
        max_goal = null;
    } else max_goal = value;

    validateGoalInvariant();

    loadData(true);
}



function clearFilters() {
    document.querySelector('#maxGoalFilter').value = "";
    document.querySelector('#minGoalFilter').value = "";
    document.querySelector('#dateFilter').value = "";
    document.querySelector('#categoryFilter').value = "";
    document.querySelector('#recent-btn').checked = false;
    document.querySelector('#favorited-btn').checked = false;
    

    category = null;
    created_after = null;
    min_goal = null;
    max_goal = null;
    isRecent = false;
    isFavorite = false;
}


document.addEventListener('DOMContentLoaded', () => {
    normalizeCheckboxesToServer();
    addEventListenersFilter();
});