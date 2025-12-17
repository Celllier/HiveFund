
function addEventListenersContributions() {
    donateOptionButtons = document.querySelectorAll(".btn-donation-amount")
    customInput = document.querySelector("#custom-amount");

    donateOptionButtons.forEach((button) => {
        button.addEventListener("click", () => {
            if (button.classList.contains("active")) {
                button.classList.remove("active");
                return;
            }
            donateOptionButtons.forEach((btn) => btn.classList.remove("active"));
            button.classList.add("active")
            customInput.value = button.dataset.amount;
        });
    })

    customInput.addEventListener("input", () => {
        donateOptionButtons.forEach((button) => {
            button.classList.remove("active");
        })

    })

}



document.addEventListener('DOMContentLoaded', () => {
    addEventListenersContributions();
});