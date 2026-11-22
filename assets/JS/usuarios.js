// GERENCIAMENTO DE USUÁRIOS
// A proteção real (CSRF, POST, validação) está no PHP.
// Este arquivo só cuida da interface: modal e posição da página.


// MODAL DE CONFIRMAÇÃO (EXCLUIR / REATIVAR)

(function () {

    const modal = document.getElementById("modalUsuarios");

    if (!modal) {
        return;
    }

    const titulo = document.getElementById("modalUsuariosTitulo");
    const texto = document.getElementById("modalUsuariosTexto");
    const nome = document.getElementById("modalUsuariosNome");
    const id = document.getElementById("modalUsuariosId");
    const campoId = document.getElementById("modalCampoId");
    const campoAcao = document.getElementById("modalCampoAcao");
    const botaoCancelar = document.getElementById("modalUsuariosCancelar");
    const botaoConfirmar = document.getElementById("modalUsuariosConfirmar");
    const formulario = document.getElementById("formModalUsuarios");

    let botaoQueAbriu = null;

    function abrirModal(botao) {

        const acao = botao.dataset.acao;

        botaoQueAbriu = botao;

        // O ID e a ação enviados vêm sempre do botão clicado

        campoId.value = botao.dataset.id;
        campoAcao.value = acao;
        nome.textContent = botao.dataset.nome;
        id.textContent = botao.dataset.id;

        if (acao === "desativar") {

            titulo.textContent = "Deseja realmente excluir este usuário?";

            texto.textContent =
                "O usuário perderá o acesso ao MovieFlix, mas seus dados " +
                "serão preservados. A exclusão é lógica e pode ser revertida.";

            botaoConfirmar.textContent = "Confirmar";

        } else {

            titulo.textContent = "Deseja reativar este usuário?";

            texto.textContent =
                "O usuário voltará a ter acesso ao MovieFlix.";

            botaoConfirmar.textContent = "Confirmar";

        }

        modal.hidden = false;

        document.body.classList.add("modal-aberto");

        // Foco no botão mais seguro (Cancelar)

        botaoCancelar.focus();

    }

    function fecharModal() {

        modal.hidden = true;

        document.body.classList.remove("modal-aberto");

        // Limpa os campos: Cancelar não envia nada

        campoId.value = "";
        campoAcao.value = "";

        if (botaoQueAbriu) {
            botaoQueAbriu.focus();
        }

    }

    document.querySelectorAll(".js-abrir-modal").forEach(function (botao) {

        botao.addEventListener("click", function () {
            abrirModal(botao);
        });

    });

    botaoCancelar.addEventListener("click", fecharModal);

    // Clique fora da caixa fecha o modal

    modal.addEventListener("click", function (evento) {

        if (evento.target === modal) {
            fecharModal();
        }

    });

    // Esc fecha; Tab fica preso entre os dois botões

    document.addEventListener("keydown", function (evento) {

        if (modal.hidden) {
            return;
        }

        if (evento.key === "Escape") {
            fecharModal();
            return;
        }

        if (evento.key === "Tab") {

            const primeiro = botaoCancelar;
            const ultimo = botaoConfirmar;

            if (evento.shiftKey && document.activeElement === primeiro) {
                evento.preventDefault();
                ultimo.focus();
            } else if (!evento.shiftKey && document.activeElement === ultimo) {
                evento.preventDefault();
                primeiro.focus();
            }

        }

    });

    // Guarda a posição da página antes de enviar

    formulario.addEventListener("submit", function () {

        sessionStorage.setItem(
            "posicaoScrollUsuarios",
            window.scrollY
        );

    });

})();


// PESQUISA DE USUÁRIOS

const formPesquisaUsuarios = document.getElementById(
    "formPesquisaUsuarios"
);

const btnLimparUsuarios = document.getElementById(
    "btnLimparUsuarios"
);


// SALVAR POSIÇÃO AO PESQUISAR

if (formPesquisaUsuarios) {

    formPesquisaUsuarios.addEventListener("submit", function () {

        sessionStorage.setItem(
            "posicaoScrollUsuarios",
            window.scrollY
        );

    });

}


// SALVAR POSIÇÃO AO LIMPAR A PESQUISA

if (btnLimparUsuarios) {

    btnLimparUsuarios.addEventListener("click", function () {

        sessionStorage.setItem(
            "posicaoScrollUsuarios",
            window.scrollY
        );

    });

}


// RESTAURAR POSIÇÃO DA PÁGINA

window.addEventListener("load", function () {

    const posicaoSalva = sessionStorage.getItem(
        "posicaoScrollUsuarios"
    );

    if (posicaoSalva !== null) {

        window.scrollTo(
            0,
            Number(posicaoSalva)
        );

        sessionStorage.removeItem(
            "posicaoScrollUsuarios"
        );

    }

});
