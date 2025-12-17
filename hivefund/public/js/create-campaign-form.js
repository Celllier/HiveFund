function setupDropdown(wrapperId, buttonSelector, inputSelector) {
    const wrapper = document.getElementById(wrapperId);
    const button = wrapper.querySelector(buttonSelector);
    const hiddenInput = wrapper.querySelector(inputSelector);
    const items = wrapper.querySelectorAll('.dropdown-item');

    items.forEach(item => {
        item.addEventListener('click', e => {
            e.preventDefault();
            button.textContent = item.textContent;
            hiddenInput.value = item.dataset.value;
        });
    });

    if (hiddenInput.value) {
        const selectedItem = Array.from(items).find(item => item.dataset.value === hiddenInput.value);
        if (selectedItem) {
            button.textContent = selectedItem.textContent;
        }
    }
}

// Initialize both dropdowns
setupDropdown('category_dropdown_wrapper', 'button', 'input[type="hidden"]');
setupDropdown('organization_dropdown_wrapper', 'button', 'input[type="hidden"]');


document.addEventListener("DOMContentLoaded", function() {
    const goalInput = document.getElementById("campaign_goal");

    goalInput.addEventListener("input", function(e) {
        let value = e.target.value.replace(/[^0-9.]/g, ""); // digits + dot only
        const parts = value.split('.');
        if (parts.length > 2) {
            value = parts[0] + '.' + parts[1];
        }
        e.target.value = value;
    });

    goalInput.addEventListener("blur", function(e) {
        let value = e.target.value;
        if (value === "") return;
        let number = parseFloat(value);
        if (isNaN(number)) number = 0;
        e.target.value = number.toFixed(2); // always two decimals
    });
});