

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

document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-submit-form]');

    if (trigger) {
        event.preventDefault();
        trigger.closest('form').requestSubmit();
    }
});
