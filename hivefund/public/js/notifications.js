document.addEventListener('DOMContentLoaded', function () {
    const items = document.querySelectorAll('.notification-item');

    items.forEach(item => {
        item.addEventListener('click', function(e) {
            const id = this.dataset.id;
            const type = this.dataset.type;
            const badge = this.querySelector('.badge');
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Try to mark configuration as read and change badge
            fetch(`/notifications/${id}/read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({ type })
            }).then(r => {
                if (r.ok) {
                    badge.classList.remove('bg-warning','text-dark');
                    badge.classList.add('bg-success');
                    badge.textContent = 'Read';
                }
            }).catch(console.error);
        });
    });
});
