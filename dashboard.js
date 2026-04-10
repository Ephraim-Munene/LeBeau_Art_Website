document.addEventListener('DOMContentLoaded', () => {
    const items = document.querySelectorAll('.dashboard-item');
    const messageEl = document.getElementById('dashboard-message');
    const clockEl = document.getElementById('dashboard-clock');

    if (clockEl) {
        const updateClock = () => {
            const now = new Date();
            clockEl.textContent = now.toLocaleTimeString([], {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
        };

        updateClock();
        setInterval(updateClock, 1000);
    }

    items.forEach((item) => {
        item.style.cursor = 'pointer';
        item.addEventListener('click', () => {
            items.forEach((other) => {
                other.style.backgroundColor = '';
                other.style.borderColor = '';
            });

            item.style.backgroundColor = '#f4f8ff';
            item.style.borderColor = '#0f62fe';

            if (messageEl) {
                const title = item.querySelector('h3')?.textContent || 'Dashboard item';
                messageEl.textContent = `You selected: ${title}`;
            }
        });
    });
});
