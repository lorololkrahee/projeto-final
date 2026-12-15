document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || !form.dataset.confirm) {
        return;
    }

    if (!window.confirm(form.dataset.confirm)) {
        event.preventDefault();
    }
});

document.addEventListener(
    'error',
    (event) => {
        const image = event.target;
        if (image instanceof HTMLImageElement && image.hasAttribute('data-hide-on-error')) {
            image.hidden = true;
        }
    },
    true,
);
