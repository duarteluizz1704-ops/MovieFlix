// GERENCIAMENTO DE FILMES

// CONFIRMAÇÃO DE DESATIVAÇÃO DO FILME

function confirmarDisponibilidade(acao) {

        if (acao === "desativar") {
            return confirm("Deseja realmente desativar este filme?");
        }

        return confirm("Deseja realmente ativar este filme?");
    }

        const formPesquisa = document.getElementById("formPesquisa");
        const btnLimparPesquisa = document.getElementById("btnLimparPesquisa");

        // Salvar posição ao pesquisar
        if (formPesquisa) {

            formPesquisa.addEventListener("submit", function () {

                sessionStorage.setItem(
                    "posicaoScrollFilmes",
                    window.scrollY
                );

            });

        }

        // Salvar posição ao limpar a pesquisa
        if (btnLimparPesquisa) {

            btnLimparPesquisa.addEventListener("click", function () {

                sessionStorage.setItem(
                    "posicaoScrollFilmes",
                    window.scrollY
                );

            });

        }

        // Restaurar posição após recarregar
        window.addEventListener("load", function () {

            const parametros = new URLSearchParams(window.location.search);

            if (
                parametros.has("pesquisa") ||
                sessionStorage.getItem("posicaoScrollFilmes") !== null
            ) {

                const posicaoSalva = sessionStorage.getItem(
                    "posicaoScrollFilmes"
                );

                if (posicaoSalva !== null) {

                    window.scrollTo(
                        0,
                        Number(posicaoSalva)
                    );

                    sessionStorage.removeItem("posicaoScrollFilmes");

                }

            }

        });