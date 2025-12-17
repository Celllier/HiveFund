// Button to go back to top of the page
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('back-to-top');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            btn.style.display = 'block';
        } else {
            btn.style.display = 'none';
        }
    });

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});

// Add comment section
const input = document.getElementById('commentInput');
const actions = document.getElementById('commentActions');
const cancelBtn = document.getElementById('cancelBtn');

input.addEventListener('focus', () => {
    actions.classList.remove('d-none');
});

cancelBtn.addEventListener('click', () => {
    input.value = "";
    actions.classList.add('d-none');
    input.blur();
});


// Appear form for report
document.getElementById('report-btn').addEventListener('click', function() {
    const form = document.getElementById('report-form');
    if (form.style.display === 'none') {
        form.style.display = 'block';
        form.scrollIntoView({ behavior: 'smooth' });
    } else {
        form.style.display = 'none';
    }
 });