

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Behaviour is attached here because the Content-Security-Policy blocks inline handlers.
document.addEventListener('submit', (event) => {
    const message = event.target.dataset.confirm;

    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});

document.addEventListener('change', (event) => {
    if (event.target.matches('[data-autosubmit]')) {
        event.target.form.requestSubmit();
    }
});

document.addEventListener('click', async (event) => {
    const button = event.target.closest('[data-share]');

    if (!button) {
        return;
    }

    const { share: url, shareTitle: title } = button.dataset;

    try {
        if (navigator.share) {
            await navigator.share({ title, url });
        } else {
            await navigator.clipboard.writeText(url);
            window.alert('Link copied.');
        }
    } catch (error) {
        // Closing the share sheet is not a failure; anything else offers the link to copy by hand.
        if (error.name !== 'AbortError') {
            window.prompt('Copy this link', url);
        }
    }
});

document.addEventListener('click', async (event) => {
    const button = event.target.closest('[data-copy]');

    if (!button) {
        return;
    }

    try {
        await navigator.clipboard.writeText(button.dataset.copy);
        button.textContent = 'Copied';
    } catch {
        window.prompt('Copy this', button.dataset.copy);
    }
});

document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-submit-form]');

    if (trigger) {
        event.preventDefault();
        trigger.closest('form').requestSubmit();
    }
});
