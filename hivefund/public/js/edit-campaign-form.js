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

document.querySelector('.delete-campaign-btn').addEventListener('click', function() {
    if (confirm("Are you sure you want to delete this campaign? This action cannot be undone.")) {
        document.getElementById('deleteCampaignForm').submit();
    }
});