// Mobile navigation
const menu = document.querySelector('[data-menu]');

document.querySelectorAll('[data-menu-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const open = menu.toggleAttribute('data-open');
        document.querySelectorAll('[data-menu-toggle]').forEach((b) => b.setAttribute('aria-expanded', open));
    });
});

// Dialogs: data-dialog="id" opens one, data-close shuts the one it sits in.
document.addEventListener('click', (event) => {
    const opener = event.target.closest('[data-dialog]');

    if (opener) {
        document.getElementById(opener.dataset.dialog)?.showModal();
    } else if (event.target.closest('[data-close]') || event.target.matches('dialog')) {
        event.target.closest('dialog')?.close();
    }
});

// Dismiss notices
document.querySelectorAll('[data-notice] button').forEach((button) => {
    button.addEventListener('click', () => button.closest('[data-notice]').remove());
});

// Stop double submits. Re-enabled when coming back with the browser's Back button.
document.addEventListener('submit', (event) => {
    if (event.target.method === 'post') {
        event.target.querySelectorAll('[type=submit]').forEach((button) => (button.disabled = true));
    }
});
window.addEventListener('pageshow', () => {
    document.querySelectorAll('[type=submit]:disabled').forEach((button) => (button.disabled = false));
});
