import './loja/carrinho.js';
import './loja/checkout.js';
import './loja/produto.js';

(() => {
    if (window.__bfUiInit) return;
    window.__bfUiInit = true;

    document.addEventListener("click", (event) => {
        const toggleBtn = event.target.closest("#bf-cat-toggle-btn");
        const panel = document.getElementById("bf-cat-panel");
        const btn = document.getElementById("bf-cat-toggle-btn");

        if (toggleBtn && panel && btn) {
            event.preventDefault();
            const isOpen = panel.classList.toggle("is-open");
            btn.setAttribute("aria-expanded", String(isOpen));
            return;
        }

        if (panel && btn && !event.target.closest("#bf-cat-panel")) {
            panel.classList.remove("is-open");
            btn.setAttribute("aria-expanded", "false");
        }
    });

    document.addEventListener("keydown", (event) => {
        if (event.key !== "Escape") return;
        const panel = document.getElementById("bf-cat-panel");
        const btn = document.getElementById("bf-cat-toggle-btn");
        if (panel && btn && panel.classList.contains("is-open")) {
            panel.classList.remove("is-open");
            btn.setAttribute("aria-expanded", "false");
        }
    });

    if (window.__bfQtyHandlerAttached) return;
    window.__bfQtyHandlerAttached = true;

    const resolverAcao = (btn) => {
        const explicit = (
            btn.dataset.action ||
            btn.getAttribute("data-qty-action") ||
            ""
        ).toLowerCase();
        if (["plus", "increment", "increase", "+"].includes(explicit))
            return "plus";
        if (["minus", "decrement", "decrease", "-", "−"].includes(explicit))
            return "minus";

        const aria = (btn.getAttribute("aria-label") || "").toLowerCase();
        if (
            aria.includes("aumentar") ||
            aria.includes("mais") ||
            aria.includes("add")
        )
            return "plus";
        if (
            aria.includes("diminuir") ||
            aria.includes("menos") ||
            aria.includes("sub")
        )
            return "minus";

        const texto = (btn.textContent || "").trim();
        if (texto === "+" || texto === "＋") return "plus";
        if (texto === "-" || texto === "−" || texto === "–") return "minus";

        return null;
    };

    const encontrarInput = (btn) => {
        if (btn.closest("form[action*='/carrinho/']")) {
            return null;
        }

        const targetId =
            btn.dataset.target || btn.getAttribute("aria-controls");
        if (targetId) {
            const byId = document.getElementById(targetId);
            if (byId) return byId;
        }

        const container = btn.closest(
            ".bf-qtd-controle, .input-group, .bf-qtd-box, .quantidade-box, tr, form, .card-body",
        );
        if (container) {
            const found = container.querySelector(
                "input[type='number'], input:not([type='hidden'])[name*='quantidade' i], input:not([type='hidden'])[id*='quantidade' i], input:not([type='hidden'])[name*='qtd' i]",
            );
            if (found) return found;
        }

        return null;
    };

    document.addEventListener(
        "click",
        (event) => {
            const btn = event.target.closest("button, a, [role='button']");
            if (!btn || btn.disabled || btn.classList.contains("disabled"))
                return;
            if (btn.id === "btn-qtd-menos" || btn.id === "btn-qtd-mais") return;

            const acao = resolverAcao(btn);
            if (!acao) return;

            const input = encontrarInput(btn);
            if (!input || input.disabled) return;

            event.preventDefault();
            event.stopImmediatePropagation();

            const step = Math.max(1, parseInt(input.step || "1", 10) || 1);
            const minAttr = input.min !== "" ? parseInt(input.min, 10) : 1;
            const min = Number.isNaN(minAttr) ? 1 : minAttr;

            const maxRaw = input.max !== "" ? input.max : input.dataset.max;
            const maxParsed =
                maxRaw !== undefined && maxRaw !== ""
                    ? parseInt(maxRaw, 10)
                    : Infinity;
            const max = Number.isNaN(maxParsed) ? Infinity : maxParsed;

            let atual = parseInt(input.value || String(min), 10);
            if (Number.isNaN(atual)) atual = min;

            if (acao === "plus") {
                atual = Math.min(max, atual + step);
            } else if (acao === "minus") {
                atual = Math.max(min, atual - step);
            }

            input.value = String(atual);
            input.dispatchEvent(new Event("input", { bubbles: true }));
            input.dispatchEvent(new Event("change", { bubbles: true }));
        },
        true,
    );
})();
