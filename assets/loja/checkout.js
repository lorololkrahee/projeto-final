const initCheckout = () => {
    const checkoutForm = document.querySelector('[data-bf-checkout]');
    if (!checkoutForm || checkoutForm.dataset.bfCheckoutInit === '1') {
        return;
    }
    checkoutForm.dataset.bfCheckoutInit = '1';

    const telefoneInput = document.getElementById('cliente_telefone');
    const formatarTelefone = (valor) => {
        const digitos = String(valor || '').replace(/\D/g, '').slice(0, 11);

        if (digitos.length === 0) return '';
        if (digitos.length <= 2) return `(${digitos}`;
        if (digitos.length <= 6) {
            return `(${digitos.slice(0, 2)}) ${digitos.slice(2)}`;
        }
        if (digitos.length <= 10) {
            return `(${digitos.slice(0, 2)}) ${digitos.slice(2, 6)}-${digitos.slice(6)}`;
        }

        return `(${digitos.slice(0, 2)}) ${digitos.slice(2, 7)}-${digitos.slice(7, 11)}`;
    };

    const bloquearNaoDigitos = (event) => {
        if (event.type === 'beforeinput') {
            if (event.data && /\D/.test(event.data)) {
                event.preventDefault();
            }
            return;
        }

        const teclasControle = [
            'Backspace',
            'Delete',
            'Tab',
            'Escape',
            'Enter',
            'ArrowLeft',
            'ArrowRight',
            'ArrowUp',
            'ArrowDown',
            'Home',
            'End',
        ];

        if (
            teclasControle.includes(event.key) ||
            event.ctrlKey ||
            event.metaKey ||
            event.altKey
        ) {
            return;
        }

        if (!/^\d$/.test(event.key)) {
            event.preventDefault();
        }
    };

    if (telefoneInput) {
        telefoneInput.addEventListener('beforeinput', bloquearNaoDigitos);
        telefoneInput.addEventListener('keydown', bloquearNaoDigitos);
        telefoneInput.addEventListener('input', (event) => {
            const formatado = formatarTelefone(event.target.value);
            if (event.target.value !== formatado) {
                event.target.value = formatado;
            }
        });
        telefoneInput.value = formatarTelefone(telefoneInput.value);
    }

    const cepInput = document.getElementById('endereco_cep');
    const logradouroInput = document.getElementById('endereco_logradouro');
    const numeroInput = document.getElementById('endereco_numero');
    const bairroInput = document.getElementById('endereco_bairro');
    const cidadeInput = document.getElementById('endereco_cidade');
    const ufInput = document.getElementById('endereco_uf');
    const feedbackEl = document.getElementById('endereco_cep_feedback');
    let lookupSequence = 0;

    const setFeedback = (message, type = 'muted') => {
        if (!feedbackEl) return;
        feedbackEl.textContent = message;
        feedbackEl.className = `form-text text-${type}`;
    };

    const limparCamposEndereco = () => {
        if (logradouroInput) logradouroInput.value = '';
        if (bairroInput) bairroInput.value = '';
        if (cidadeInput) cidadeInput.value = '';
        if (ufInput) ufInput.value = '';
    };

    const buscarCep = async () => {
        if (!cepInput) return;

        const requestSequence = ++lookupSequence;
        const cepDigitos = cepInput.value.replace(/\D/g, '');
        if (cepDigitos.length === 0) {
            setFeedback('');
            return;
        }

        if (cepDigitos.length !== 8) {
            setFeedback('Digite um CEP com 8 números.', 'danger');
            return;
        }

        cepInput.value = cepDigitos.replace(/^(\d{5})(\d{3})$/, '$1-$2');
        setFeedback('Consultando CEP...', 'muted');

        try {
            const lookupUrl = new URL(
                checkoutForm.dataset.cepLookupUrl,
                window.location.origin,
            );
            lookupUrl.searchParams.set('cep', cepDigitos);

            const response = await fetch(lookupUrl, {
                headers: { Accept: 'application/json' },
            });
            const dados = await response.json();

            if (requestSequence !== lookupSequence) {
                return;
            }

            if (!response.ok) {
                limparCamposEndereco();
                setFeedback(
                    dados.message || 'Não foi possível consultar este CEP.',
                    'danger',
                );
                return;
            }

            if (logradouroInput && dados.logradouro) {
                logradouroInput.value = dados.logradouro;
            }
            if (bairroInput && dados.bairro) {
                bairroInput.value = dados.bairro;
            }
            if (cidadeInput && dados.localidade) {
                cidadeInput.value = dados.localidade;
            }
            if (ufInput && dados.uf) {
                ufInput.value = dados.uf.toUpperCase();
            }

            setFeedback('Endereço preenchido automaticamente.', 'success');
            if (numeroInput && !numeroInput.value) {
                numeroInput.focus();
            }
        } catch {
            if (requestSequence !== lookupSequence) {
                return;
            }

            setFeedback(
                'Não foi possível consultar o CEP agora. Preencha manualmente.',
                'danger',
            );
        }
    };

    if (cepInput) {
        cepInput.addEventListener('beforeinput', bloquearNaoDigitos);
        cepInput.addEventListener('keydown', bloquearNaoDigitos);
        cepInput.addEventListener('blur', buscarCep);
        cepInput.addEventListener('input', () => {
            const digitos = cepInput.value.replace(/\D/g, '').slice(0, 8);
            cepInput.value =
                digitos.length > 5
                    ? digitos.replace(/^(\d{5})(\d{1,3})$/, '$1-$2')
                    : digitos;

            if (digitos.length === 8) {
                buscarCep();
            } else {
                lookupSequence++;
            }
        });
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCheckout, { once: true });
} else {
    initCheckout();
}

document.addEventListener('turbo:load', initCheckout);
