(() => {
            const initQtdProduto = () => {
                const inputQtd = document.getElementById("input-qtd-produto");
                const btnMenos = document.getElementById("btn-qtd-menos");
                const btnMais = document.getElementById("btn-qtd-mais");

                if (!inputQtd || !btnMenos || !btnMais || inputQtd.disabled) return;
                if (inputQtd.dataset.bfQtdInit === "1") return;
                inputQtd.dataset.bfQtdInit = "1";

                const minVal = Math.max(1, Number(inputQtd.min || 1));
                const maxVal = Math.max(minVal, Number(inputQtd.max || minVal));

                const clamp = (val) => {
                    const num = Number(val);
                    if (Number.isNaN(num)) return minVal;
                    return Math.min(maxVal, Math.max(minVal, num));
                };

                const ajustar = (delta) => {
                    inputQtd.value = clamp(clamp(inputQtd.value || minVal) + delta);
                };

                btnMenos.addEventListener("click", (e) => {
                    e.preventDefault();
                    ajustar(-1);
                });

                btnMais.addEventListener("click", (e) => {
                    e.preventDefault();
                    ajustar(1);
                });

                inputQtd.addEventListener("change", () => {
                    inputQtd.value = clamp(inputQtd.value || minVal);
                });
            };

            if (document.readyState === "loading") {
                document.addEventListener("DOMContentLoaded", initQtdProduto);
            } else {
                initQtdProduto();
            }

            document.addEventListener("turbo:load", initQtdProduto);
        })();
