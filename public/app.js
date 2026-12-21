/* Fundi Gari: small helpers that make the pages feel like an app. No build step needed. */

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch((error) => console.error('Service worker registration failed:', error));
    });
}

/* ---------- Install the app ---------- */
let installPrompt;
const installPanels = document.querySelectorAll('[data-install-panel]');
const isIos = /iPad|iPhone|iPod/.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
const isInstalled = window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;

if (!isInstalled) {
    installPanels.forEach((panel) => {
        panel.hidden = false;
        panel.querySelector('.install-button').hidden = isIos;
        panel.querySelector('[data-ios-install-help]').hidden = !isIos;
    });
}

window.addEventListener('beforeinstallprompt', (event) => {
    event.preventDefault();
    installPrompt = event;
});

window.addEventListener('appinstalled', () => installPanels.forEach((panel) => { panel.hidden = true; }));

document.querySelectorAll('.install-button').forEach((button) => button.addEventListener('click', async () => {
    if (!installPrompt) {
        button.closest('[data-install-panel]')?.querySelector('[data-browser-install-help]')?.removeAttribute('hidden');
        return;
    }
    const prompt = installPrompt;
    installPrompt = null;
    prompt.prompt();
    await prompt.userChoice;
}));

/* ---------- Confirm before deleting ---------- */
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

/* ---------- Toast fades away ---------- */
document.querySelectorAll('.toast').forEach((toast) => {
    setTimeout(() => toast.classList.add('toast-hide'), 4000);
    toast.addEventListener('click', () => toast.classList.add('toast-hide'));
});

