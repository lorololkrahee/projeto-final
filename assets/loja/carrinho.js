document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || form.id !== 'form-checkout') {
        return;
    }

    const container = document.getElementById('checkout-inputs');
    if (!container) {
        return;
    }

    container.replaceChildren();
    document.querySelectorAll('.bf-item-check:checked').forEach((checkbox) => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'itens_selecionados[]';
        input.value = checkbox.value;
        container.appendChild(input);
    });
});
