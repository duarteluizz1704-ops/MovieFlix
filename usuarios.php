<?php

/**
 * usuarios.php
 *
 * Gerenciamento administrativo de usuários (Sprint 01).
 * - Lista e pesquisa usuários (SELECT + JOIN com planos e endereços)
 * - Baixa lógica (Excluir) e reativação, somente via POST + CSRF
 * - Confirmação por modal, auditoria e padrão Post/Redirect/Get
 */

require_once "includes/config.php";

// Proteção: somente administradores podem acessar

if (
    !isset($_SESSION["id_usuario"]) ||
    ($_SESSION["tipo_usuario"] ?? "") !== "admin"
) {
    header("Location: login.php");
    exit;
}

// Token CSRF

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION["csrf_token"];

// Escape de saída

function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, "UTF-8");
}

// Registra auditoria (sem senhas e sem nomes: apenas IDs, operação e resultado)

function registrarAuditoria(
    PDO $pdo,
    int $idAdmin,
    int $idAlvo,
    string $operacao,
    string $descricao,
    string $resultado
): void {
    $sql = "INSERT INTO auditoria_usuarios
                (id_admin, id_usuario_afetado, operacao, descricao, resultado)
            VALUES
                (:id_admin, :id_usuario_afetado, :operacao, :descricao, :resultado)";

    $consulta = $pdo->prepare($sql);

    $consulta->execute([
        ":id_admin" => $idAdmin,
        ":id_usuario_afetado" => $idAlvo,
        ":operacao" => $operacao,
        ":descricao" => $descricao,
        ":resultado" => $resultado
    ]);
}

// Filtros (GET)

$pesquisa = mb_substr(trim($_GET["pesquisa"] ?? ""), 0, 100, "UTF-8");

$statusFiltro = $_GET["status"] ?? "ativos";

if (!in_array($statusFiltro, ["ativos", "excluidos", "todos"], true)) {
    $statusFiltro = "ativos";
}

$parametrosUrl = [];

if ($pesquisa !== "") {
    $parametrosUrl["pesquisa"] = $pesquisa;
}

if ($statusFiltro !== "ativos") {
    $parametrosUrl["status"] = $statusFiltro;
}

$queryAtual = $parametrosUrl ? "?" . http_build_query($parametrosUrl) : "";

// Processamento de exclusão lógica e reativação (POST)

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $flash = ["tipo" => "erro", "msg" => "Solicitação inválida."];

    if (
        !isset($_POST["csrf_token"]) ||
        !is_string($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {

        $flash["msg"] = "Solicitação inválida. Atualize a página e tente novamente.";

    } else {

        $idUsuario = (
            isset($_POST["id_usuario"]) &&
            is_string($_POST["id_usuario"])
        )
            ? filter_var($_POST["id_usuario"], FILTER_VALIDATE_INT)
            : false;

        $acao = $_POST["acao"] ?? "";

        if (!$idUsuario || $idUsuario <= 0) {

            $flash["msg"] = "Usuário inválido.";

        } elseif (!in_array($acao, ["desativar", "ativar"], true)) {

            $flash["msg"] = "Operação inválida.";

        } elseif ($idUsuario === (int) $_SESSION["id_usuario"]) {

            $flash["msg"] = "Você não pode desativar sua própria conta.";

        } else {

            $idAdmin = (int) $_SESSION["id_usuario"];
            $novoStatus = ($acao === "ativar") ? 1 : 0;
            $operacao = ($novoStatus === 0) ? "EXCLUIR" : "REATIVAR";

            try {

                $pdo->beginTransaction();

                // Trava a linha para evitar duas baixas simultâneas

                $consulta = $pdo->prepare(
                    "SELECT id_usuario, ativo
                     FROM usuario
                     WHERE id_usuario = :id_usuario
                     FOR UPDATE"
                );

                $consulta->execute([":id_usuario" => $idUsuario]);

                $usuarioAlvo = $consulta->fetch();

                if (!$usuarioAlvo) {

                    $pdo->rollBack();

                    $flash["msg"] = "Usuário não encontrado.";

                } elseif ((int) $usuarioAlvo["ativo"] === $novoStatus) {

                    // Repetição: não altera nada, mas fica registrada

                    registrarAuditoria(
                        $pdo,
                        $idAdmin,
                        $idUsuario,
                        $operacao,
                        "Operação repetida; nenhuma alteração realizada.",
                        "IGNORADO"
                    );

                    $pdo->commit();

                    $flash["msg"] = "Este usuário já está com esse status.";

                } else {

                    $sql = ($novoStatus === 0)
                        ? "UPDATE usuario
                           SET ativo = 0, baixado_em = NOW()
                           WHERE id_usuario = :id_usuario"
                        : "UPDATE usuario
                           SET ativo = 1, baixado_em = NULL
                           WHERE id_usuario = :id_usuario";

                    $consulta = $pdo->prepare($sql);

                    $consulta->execute([":id_usuario" => $idUsuario]);

                    registrarAuditoria(
                        $pdo,
                        $idAdmin,
                        $idUsuario,
                        $operacao,
                        ($novoStatus === 0)
                            ? "Baixa lógica realizada."
                            : "Reativação realizada.",
                        "SUCESSO"
                    );

                    $pdo->commit();

                    $flash = [
                        "tipo" => "sucesso",
                        "msg" => ($novoStatus === 0)
                            ? "Usuário excluído com sucesso."
                            : "Usuário reativado com sucesso."
                    ];
                }

            } catch (PDOException $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                // Detalhe técnico só no log do servidor, nunca na tela

                error_log("usuarios.php: " . $e->getMessage());

                // Tenta registrar a falha (melhor esforço)

                try {
                    registrarAuditoria(
                        $pdo,
                        $idAdmin,
                        $idUsuario,
                        $operacao,
                        "Falha ao processar a operação.",
                        "FALHA"
                    );
                } catch (PDOException $e2) {
                    error_log("usuarios.php (auditoria): " . $e2->getMessage());
                }

                $flash["msg"] = "Não foi possível realizar a operação.";
            }
        }
    }

    // Post/Redirect/Get: evita reenvio do formulário ao atualizar (F5)

    $_SESSION["flash"] = $flash;

    header("Location: usuarios.php" . $queryAtual);
    exit;
}

// Mensagem flash (vinda do redirecionamento)

$erro = "";
$sucesso = "";

if (isset($_SESSION["flash"])) {

    if (($_SESSION["flash"]["tipo"] ?? "") === "sucesso") {
        $sucesso = (string) $_SESSION["flash"]["msg"];
    } else {
        $erro = (string) ($_SESSION["flash"]["msg"] ?? "");
    }

    unset($_SESSION["flash"]);
}

// Listagem: SELECT + JOIN (usuario → planos, usuario → enderecos)

$usuarios = [];
$indicadores = [
    "total" => 0,
    "ativos" => 0,
    "inativos" => 0,
    "administradores" => 0
];

try {

    $condicoes = [];
    $parametros = [];

    if ($pesquisa !== "") {

        $like = "%" . addcslashes($pesquisa, "%_\\") . "%";

        $condicoes[] = "(u.nome LIKE :pesquisa_nome OR u.email LIKE :pesquisa_email)";
        $parametros[":pesquisa_nome"] = $like;
        $parametros[":pesquisa_email"] = $like;
    }

    if ($statusFiltro === "ativos") {
        $condicoes[] = "u.ativo = 1";
    } elseif ($statusFiltro === "excluidos") {
        $condicoes[] = "u.ativo = 0";
    }

    $sql = "SELECT
                u.id_usuario,
                u.nome,
                u.email,
                u.telefone_cliente,
                u.data_cadastro,
                u.tipo_usuario,
                u.ativo,
                u.baixado_em,
                p.nome AS plano,
                en.logradouro,
                en.bairro,
                en.cidade,
                en.uf,
                COALESCE(a.total_alugueis, 0) AS total_alugueis,
                COALESCE(av.total_avaliacoes, 0) AS total_avaliacoes
            FROM usuario u
            LEFT JOIN planos p
                ON p.id_plano = u.id_plano
            LEFT JOIN enderecos en
                ON en.id_endereco = u.id_endereco
            LEFT JOIN (
                SELECT id_usuario, COUNT(*) AS total_alugueis
                FROM aluguel
                GROUP BY id_usuario
            ) a
                ON a.id_usuario = u.id_usuario
            LEFT JOIN (
                SELECT id_usuario, COUNT(*) AS total_avaliacoes
                FROM avaliacao
                GROUP BY id_usuario
            ) av
                ON av.id_usuario = u.id_usuario";

    if ($condicoes) {
        $sql .= " WHERE " . implode(" AND ", $condicoes);
    }

    $sql .= " ORDER BY u.id_usuario DESC";

    $consulta = $pdo->prepare($sql);
    $consulta->execute($parametros);

    $usuarios = $consulta->fetchAll();

    // Indicadores

    $consulta = $pdo->query(
        "SELECT
            COUNT(*) AS total,
            COALESCE(SUM(ativo = 1), 0) AS ativos,
            COALESCE(SUM(ativo = 0), 0) AS inativos,
            COALESCE(SUM(tipo_usuario = 'admin'), 0) AS administradores
         FROM usuario"
    );

    $indicadores = $consulta->fetch();

} catch (PDOException $e) {

    error_log("usuarios.php (listagem): " . $e->getMessage());

    $erro = "Não foi possível carregar os usuários no momento.";
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MovieFlix - Usuários</title>

    <link rel="stylesheet" href="assets/CSS/style.css">

    <script src="assets/JS/script.js" defer></script>

    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

</head>

<body>

    <?php include 'header.php'; ?>

    <main class="usuarios-page">

        <!-- TOPO -->

        <section class="usuarios-topo">

            <div>

                <span class="usuarios-etiqueta">ADMINISTRAÇÃO</span>

                <h1>Gerenciamento de usuários</h1>

                <p>
                    Consulte, pesquise e gerencie as contas cadastradas
                    no MovieFlix.
                </p>

            </div>

            <div class="usuarios-topo-info">

                <span>Área administrativa</span>

                <strong>Usuários</strong>

            </div>

        </section>


        <!-- MENSAGENS -->

        <?php if ($erro !== ""): ?>
            <div class="usuarios-mensagem mensagem-erro" role="alert">
                <?= e($erro) ?>
            </div>
        <?php endif; ?>

        <?php if ($sucesso !== ""): ?>
            <div class="usuarios-mensagem mensagem-sucesso" role="status">
                <?= e($sucesso) ?>
            </div>
        <?php endif; ?>


        <!-- INDICADORES -->

        <section class="usuarios-indicadores">

            <article class="usuario-indicador">
                <span class="indicador-usuario-icone">♙</span>
                <div>
                    <p>Total de usuários</p>
                    <h2><?= (int) $indicadores["total"] ?></h2>
                </div>
            </article>

            <article class="usuario-indicador">
                <span class="indicador-usuario-icone">✓</span>
                <div>
                    <p>Usuários ativos</p>
                    <h2><?= (int) $indicadores["ativos"] ?></h2>
                </div>
            </article>

            <article class="usuario-indicador">
                <span class="indicador-usuario-icone">⊘</span>
                <div>
                    <p>Usuários excluídos</p>
                    <h2><?= (int) $indicadores["inativos"] ?></h2>
                </div>
            </article>

            <article class="usuario-indicador">
                <span class="indicador-usuario-icone">★</span>
                <div>
                    <p>Administradores</p>
                    <h2><?= (int) $indicadores["administradores"] ?></h2>
                </div>
            </article>

        </section>


        <!-- LISTAGEM -->

        <section class="usuarios-bloco">

            <div class="usuarios-bloco-topo">

                <div>

                    <span class="usuarios-etiqueta">BANCO DE DADOS</span>

                    <h2>Usuários cadastrados</h2>

                    <p>Lista de contas registradas no sistema.</p>

                </div>

            </div>


            <!-- PESQUISA + FILTRO -->

            <form method="GET" action="usuarios.php"
                class="usuarios-pesquisa" id="formPesquisaUsuarios">

                <div class="usuarios-campo-pesquisa">

                    <span>⌕</span>

                    <input
                        type="search"
                        name="pesquisa"
                        maxlength="100"
                        placeholder="Pesquisar por nome ou e-mail..."
                        value="<?= e($pesquisa) ?>"
                    >

                </div>

                <select name="status" class="usuarios-filtro-status"
                    aria-label="Filtrar por status">

                    <option value="ativos" <?= $statusFiltro === "ativos" ? "selected" : "" 
                        ?>>
                        Ativos
                    </option>

                    <option value="excluidos" <?= $statusFiltro === "excluidos" ? "selected" : "" ?>>
                        Excluídos
                    </option>

                    <option value="todos" <?= $statusFiltro === "todos" ? "selected" : "" ?>>
                        Todos
                    </option>

                </select>

                <button type="submit" class="usuarios-botao-pesquisar">
                    Pesquisar
                </button>

                <?php if ($pesquisa !== "" || $statusFiltro !== "ativos"): ?>
                    <a href="usuarios.php" class="usuarios-botao-limpar" id="btnLimparUsuarios">
                        Limpar
                    </a>
                <?php endif; ?>

            </form>


            <!-- TABELA -->

            <div class="usuarios-tabela-container">

                <table class="usuarios-tabela">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Usuário</th>
                            <th>Contato</th>
                            <th>Tipo</th>
                            <th>Plano</th>
                            <th>Endereço</th>
                            <th>Aluguéis</th>
                            <th>Avaliações</th>
                            <th>Cadastro</th>
                            <th>Status</th>
                            <th>Ação</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (count($usuarios) > 0): ?>

                            <?php foreach ($usuarios as $usuario): ?>

                                <tr>

                                    <td>#<?= (int) $usuario["id_usuario"] ?></td>

                                    <td>
                                        <div class="usuario-identificacao">

                                            <span class="usuario-avatar">
                                                <?= e(mb_strtoupper(mb_substr($usuario["nome"], 0, 1, "UTF-8"), "UTF-8")) ?>
                                            </span>

                                            <div>
                                                <strong><?= e($usuario["nome"]) ?></strong>
                                                <small><?= e($usuario["email"]) ?></small>
                                            </div>

                                        </div>
                                    </td>

                                    <td><?= e($usuario["telefone_cliente"] ?? "Não informado") ?></td>

                                    <td>
                                        <?php if ($usuario["tipo_usuario"] === "admin"): ?>
                                            <span class="usuario-tipo admin">Administrador</span>
                                        <?php else: ?>
                                            <span class="usuario-tipo cliente">Cliente</span>
                                        <?php endif; ?>
                                    </td>

                                    <td><?= e($usuario["plano"] ?? "—") ?></td>

                                    <td>
                                        <?= $usuario["logradouro"] !== null
                                            ? e($usuario["logradouro"] . ", " . $usuario["bairro"] . " - " . $usuario["cidade"] . "/" . $usuario["uf"])
                                            : "—" ?>
                                    </td>

                                    <td><?= (int) $usuario["total_alugueis"] ?></td>

                                    <td><?= (int) $usuario["total_avaliacoes"] ?></td>

                                    <td>
                                        <?= !empty($usuario["data_cadastro"])
                                            ? e(date("d/m/Y", strtotime($usuario["data_cadastro"])))
                                            : "—" ?>
                                    </td>

                                    <td>
                                        <?php if ((int) $usuario["ativo"] === 1): ?>
                                            <span class="usuario-status ativo">Ativo</span>
                                        <?php else: ?>
                                            <span class="usuario-status inativo">Excluído</span>
                                            <?php if (!empty($usuario["baixado_em"])): ?>
                                                <small>
                                                    em <?= e(date("d/m/Y", strtotime($usuario["baixado_em"]))) ?>
                                                </small>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php if ((int) $usuario["id_usuario"] !== (int) $_SESSION["id_usuario"]): ?>

                                            <?php if ((int) $usuario["ativo"] === 1): ?>

                                                <button
                                                    type="button"
                                                    class="usuario-botao-acao desativar js-abrir-modal"
                                                    data-id="<?= (int) $usuario["id_usuario"] ?>"
                                                    data-nome="<?= e($usuario["nome"]) ?>"
                                                    data-acao="desativar"
                                                >
                                                    Excluir
                                                </button>

                                            <?php else: ?>

                                                <button
                                                    type="button"
                                                    class="usuario-botao-acao ativar js-abrir-modal"
                                                    data-id="<?= (int) $usuario["id_usuario"] ?>"
                                                    data-nome="<?= e($usuario["nome"]) ?>"
                                                    data-acao="ativar"
                                                >
                                                    Reativar
                                                </button>

                                            <?php endif; ?>

                                        <?php else: ?>

                                            <span class="usuario-proprio">Sua conta</span>

                                        <?php endif; ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="11" class="usuarios-vazio">
                                    <?php if ($pesquisa !== ""): ?>
                                        Nenhum usuário encontrado para essa pesquisa.
                                    <?php else: ?>
                                        Nenhum usuário nesta lista.
                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>


            <div class="usuarios-rodape-tabela">
                <p><?= count($usuarios) ?> usuário(s) encontrado(s)</p>
            </div>

        </section>

    </main>


    <!-- MODAL DE CONFIRMAÇÃO -->

    <div class="modal-usuarios" id="modalUsuarios" hidden>

        <div class="modal-usuarios-caixa"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modalUsuariosTitulo"
            aria-describedby="modalUsuariosTexto">

            <h2 id="modalUsuariosTitulo"></h2>

            <p class="modal-usuarios-alvo">
                Usuário: <strong id="modalUsuariosNome"></strong>
                (ID #<span id="modalUsuariosId"></span>)
            </p>

            <p id="modalUsuariosTexto"></p>

            <form method="POST" action="usuarios.php<?= e($queryAtual) ?>" id="formModalUsuarios">

                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                <input type="hidden" name="id_usuario" id="modalCampoId" value="">
                <input type="hidden" name="acao" id="modalCampoAcao" value="">

                <div class="modal-usuarios-botoes">

                    <button type="button" class="modal-botao cancelar" id="modalUsuariosCancelar">
                        Cancelar
                    </button>

                    <button type="submit" class="modal-botao confirmar" id="modalUsuariosConfirmar">
                        Confirmar
                    </button>

                </div>

            </form>

        </div>

    </div>

    <script src="assets/JS/usuarios.js" defer></script>

    <?php include 'footer.php'; ?>

</body>

</html>
