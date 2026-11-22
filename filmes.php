<?php

require_once "includes/config.php";

// Verifica se o usuário é administrador
if (
    !isset($_SESSION["id_usuario"]) ||
    $_SESSION["tipo_usuario"] !== "admin"
) {
    header("Location: login.php");
    exit;
}

// Token de segurança
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION["csrf_token"];

$erro = "";

// ================================
// PROCESSAMENTO DOS FORMULÁRIOS
// ================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verifica o token CSRF
    if (
        !isset($_POST["csrf_token"]) ||
        !is_string($_POST["csrf_token"]) ||
        !hash_equals($csrfToken, $_POST["csrf_token"])
    ) {

        $erro = "Solicitação inválida. Tente novamente.";

    } else {

        $acao = $_POST["acao"] ?? "";

        // ================================
        // CADASTRAR OU EDITAR FILME
        // ================================

        if ($acao === "salvar") {

            $id_filme = filter_var(
                $_POST["id_filme"] ?? 0,
                FILTER_VALIDATE_INT
            );

            $titulo = trim($_POST["titulo"] ?? "");
            $sinopse = trim($_POST["sinopse"] ?? "");
            $genero = trim($_POST["genero"] ?? "");
            $ano = filter_var(
                $_POST["ano_lancamento"] ?? "",
                FILTER_VALIDATE_INT
            );

            $duracao = filter_var(
                $_POST["duracao_minutos"] ?? "",
                FILTER_VALIDATE_INT
            );

            $classificacao = trim(
                $_POST["classificacao_indicativa"] ?? ""
            );

            $preco = $_POST["preco_aluguel"] ?? "";
            $capa = trim($_POST["capa"] ?? "");

            // Validação dos campos
            if (
                $id_filme === false ||
                $id_filme < 0 ||
                $titulo === "" ||
                $sinopse === "" ||
                $genero === "" ||
                $classificacao === "" ||
                $ano === false ||
                $duracao === false ||
                !is_numeric($preco)
            ) {
                
                $erro = "Preencha corretamente todos os campos.";

            } elseif (
                $ano < 1888 ||
                $ano > (int)date("Y") + 5
            ) {

                $erro = "Informe um ano de lançamento válido.";

            } elseif ($duracao <= 0) {

                $erro = "A duração deve ser maior que zero.";

            } elseif ((float)$preco < 0) {

                $erro = "O preço não pode ser negativo.";

            } else {

                try {

                    // EDITAR FILME
                    if ($id_filme > 0) {

                        $sql = "UPDATE filmes SET
                                    titulo = :titulo,
                                    sinopse = :sinopse,
                                    genero = :genero,
                                    ano_lancamento = :ano,
                                    duracao_minutos = :duracao,
                                    classificacao_indicativa = :classificacao,
                                    preco_aluguel = :preco,
                                    capa = :capa
                                WHERE id_filme = :id";

                        $stmt = $pdo->prepare($sql);

                        $stmt->execute([
                            ":titulo" => $titulo,
                            ":sinopse" => $sinopse,
                            ":genero" => $genero,
                            ":ano" => $ano,
                            ":duracao" => $duracao,
                            ":classificacao" => $classificacao,
                            ":preco" => $preco,
                            ":capa" => $capa,
                            ":id" => $id_filme
                        ]);

                        header("Location: filmes.php?sucesso=editado");
                        exit;

                    // CADASTRAR FILME
                    } else {

                        $sql = "INSERT INTO filmes (
                                    titulo,
                                    sinopse,
                                    genero,
                                    ano_lancamento,
                                    duracao_minutos,
                                    classificacao_indicativa,
                                    preco_aluguel,
                                    capa,
                                    disponivel
                                ) VALUES (
                                    :titulo,
                                    :sinopse,
                                    :genero,
                                    :ano,
                                    :duracao,
                                    :classificacao,
                                    :preco,
                                    :capa,
                                    1
                                )";

                        $stmt = $pdo->prepare($sql);

                        $stmt->execute([
                            ":titulo" => $titulo,
                            ":sinopse" => $sinopse,
                            ":genero" => $genero,
                            ":ano" => $ano,
                            ":duracao" => $duracao,
                            ":classificacao" => $classificacao,
                            ":preco" => $preco,
                            ":capa" => $capa
                        ]);

                        header("Location: filmes.php?sucesso=cadastrado");
                        exit;
                    }

                } catch (PDOException $e) {

                    $erro = "Não foi possível salvar o filme.";
                }
            }
        }

        // ================================
        // ATIVAR OU DESATIVAR FILME
        // ================================

        elseif ($acao === "alterar_disponibilidade") {

            $id_filme = filter_var(
                $_POST["id_filme"] ?? "",
                FILTER_VALIDATE_INT
            );

            if (!$id_filme || $id_filme <= 0) {

                $erro = "Filme inválido.";

            } else {

                try {

                    $stmt = $pdo->prepare(
                        "SELECT disponivel
                         FROM filmes
                         WHERE id_filme = :id"
                    );

                    $stmt->execute([
                        ":id" => $id_filme
                    ]);

                    $filme = $stmt->fetch(PDO::FETCH_ASSOC);

                    if (!$filme) {

                        $erro = "Filme não encontrado.";

                    } else {

                        $novoStatus = $filme["disponivel"] == 1 ? 0 : 1;

                        $stmt = $pdo->prepare(
                            "UPDATE filmes
                             SET disponivel = :status
                             WHERE id_filme = :id"
                        );

                        $stmt->execute([
                            ":status" => $novoStatus,
                            ":id" => $id_filme
                        ]);

                        header(
                            "Location: filmes.php?sucesso=" .
                            ($novoStatus == 1 ? "ativado" : "desativado")
                        );

                        exit;
                    }

                } catch (PDOException $e) {

                    $erro = "Não foi possível alterar a disponibilidade.";
                }
            }
        }
    }
}

// ================================
// MENSAGENS DE SUCESSO
// ================================

if (isset($_GET["sucesso"])) {

    switch ($_GET["sucesso"]) {

        case "cadastrado":
            $sucesso = "Filme cadastrado com sucesso!";
            break;

        case "editado":
            $sucesso = "Filme atualizado com sucesso!";
            break;

        case "desativado":
            $sucesso = "Filme desativado com sucesso!";
            break;

        case "ativado":
            $sucesso = "Filme ativado com sucesso!";
            break;
    }
}

// ================================
// PESQUISA DE FILMES
// ================================

$pesquisa = trim($_GET["pesquisa"] ?? "");

$sql = "SELECT *
        FROM filmes";

if ($pesquisa !== "") {

    $sql .= " WHERE titulo LIKE :pesquisa";
}

$sql .= " ORDER BY id_filme DESC";

$stmt = $pdo->prepare($sql);

if ($pesquisa !== "") {

    $stmt->bindValue(
        ":pesquisa",
        "%" . $pesquisa . "%",
        PDO::PARAM_STR
    );
}

$stmt->execute();

$filmes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ================================
// ESTATÍSTICAS
// ================================

$stmt = $pdo->query(
    "SELECT
        COUNT(*) AS total,
        SUM(disponivel = 1) AS disponiveis,
        SUM(disponivel = 0) AS indisponiveis
     FROM filmes"
);

$estatisticas = $stmt->fetch(PDO::FETCH_ASSOC);

// ================================
// BUSCAR FILME PARA EDITAR
// ================================

$filmeEditar = null;

if (isset($_GET["editar"])) {

    $idEditar = filter_var(
        $_GET["editar"],
        FILTER_VALIDATE_INT
    );

    if ($idEditar && $idEditar > 0) {

        $stmt = $pdo->prepare(
            "SELECT *
             FROM filmes
             WHERE id_filme = :id"
        );

        $stmt->execute([
            ":id" => $idEditar
        ]);

        $filmeEditar = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MovieFlix - Filmes</title>

    <link rel="stylesheet" href="assets/CSS/style.css">

    <script src="assets/JS/script.js" defer></script>

    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
</head>
<body>
    <?php include "header.php"; ?>

    <main class="filmes-admin">

        <section class="filmes-gerencia-topo">

            <div>
                <span class="filmes-gerencia-etiqueta">
                    ADMINISTRAÇÃO
                </span>

                <h1 class="titulo-gerencia-filmes">Gerenciamento de Filmes</h1>

                <p>
                    Cadastre, edite e gerencie os filmes do MovieFlix.
                </p>
            </div>

            <div class="data-gerencia-filmes">
                <span>Área administrativa</span>
                <strong>Filmes</strong>
            </div>

        </section>


        <?php if (!empty($erro)): ?>
            <div class="filmes-mensagem erro">
                <?= htmlspecialchars($erro) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($sucesso)): ?>
            <div class="filmes-mensagem sucesso">
                <?= htmlspecialchars($sucesso) ?>
            </div>
        <?php endif; ?>

        <!-- ESTATÍSTICAS -->

        <section class="filmes-estatisticas">

            <div class="filmes-card-estatistica">
                <span>Total de filmes</span>
                <strong><?= $estatisticas["total"] ?? 0 ?></strong>
            </div>

            <div class="filmes-card-estatistica">
                <span>Disponíveis</span>
                <strong><?= $estatisticas["disponiveis"] ?? 0 ?></strong>
            </div>

            <div class="filmes-card-estatistica">
                <span>Indisponíveis</span>
                <strong><?= $estatisticas["indisponiveis"] ?? 0 ?></strong>
            </div>

        </section>

        <!-- FORMULÁRIO -->

        <section class="filmes-formulario">

            <h2>
                <?= $filmeEditar ? "Editar filme" : "Cadastrar novo filme" ?>
            </h2>

            <form method="POST" action="filmes.php">

                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars($csrfToken) ?>">

                <input type="hidden" name="acao" value="salvar">

                <input type="hidden" name="id_filme"
                    value="<?= $filmeEditar["id_filme"] ?? 0 ?>">

                <div class="filmes-form-grid">

                    <div class="filmes-campo">
                        <label for="titulo">Título do filme</label>

                        <input type="text"
                            id="titulo"
                            name="titulo"
                            required
                            value="<?= htmlspecialchars($filmeEditar["titulo"] ?? "") ?>">
                    </div>

                    <div class="filmes-campo">
                        <label for="genero">Gênero</label>

                        <input type="text"
                            id="genero"
                            name="genero"
                            required
                            placeholder="Ex: Ação, Ficção Científica"
                            value="<?= htmlspecialchars($filmeEditar["genero"] ?? "") ?>">
                    </div>

                    <div class="filmes-campo">
                        <label for="ano_lancamento">Ano de lançamento</label>

                        <input type="number"
                            id="ano_lancamento"
                            name="ano_lancamento"
                            min="1888"
                            max="<?= date("Y") + 5 ?>"
                            required
                            value="<?= htmlspecialchars($filmeEditar["ano_lancamento"] ?? "") ?>">
                    </div>

                    <div class="filmes-campo">
                        <label for="duracao_minutos">Duração (minutos)</label>

                        <input type="number"
                            id="duracao_minutos"
                            name="duracao_minutos"
                            min="1"
                            required
                            value="<?= htmlspecialchars($filmeEditar["duracao_minutos"] ?? "") ?>">
                    </div>

                    <div class="filmes-campo">
                        <label for="classificacao_indicativa">
                            Classificação indicativa
                        </label>

                        <select id="classificacao_indicativa"
                                name="classificacao_indicativa"
                                required>

                            <option value="">Selecione</option>

                            <?php
                            $classificacoes = [
                                "Livre",
                                "10 anos",
                                "12 anos",
                                "14 anos",
                                "16 anos",
                                "18 anos"
                            ];
                            ?>

                            <?php foreach ($classificacoes as $classificacao): ?>

                                <option
                                    value="<?= htmlspecialchars($classificacao) ?>"
                                    <?= (
                                        ($filmeEditar["classificacao_indicativa"] ?? "")
                                        === $classificacao
                                    ) ? "selected" : "" ?>>

                                    <?= htmlspecialchars($classificacao) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="filmes-campo">
                        <label for="preco_aluguel">Preço do aluguel (R$)</label>

                        <input type="number"
                            id="preco_aluguel"
                            name="preco_aluguel"
                            min="0"
                            step="0.01"
                            required
                            value="<?= htmlspecialchars($filmeEditar["preco_aluguel"] ?? "") ?>">
                    </div>

                    <div class="filmes-campo filmes-campo-completo">
                        <label for="capa">Caminho da capa</label>

                        <input type="text"
                            id="capa"
                            name="capa"
                            placeholder="assets/IMG/nome-do-filme.jpg"
                            value="<?= htmlspecialchars($filmeEditar["capa"] ?? "") ?>">

                        <small>
                            Informe o caminho da imagem dentro do projeto.
                        </small>
                    </div>

                    <div class="filmes-campo filmes-campo-completo">
                        <label for="sinopse">Sinopse</label>

                        <textarea id="sinopse"
                                name="sinopse"
                                rows="5"
                                required><?= htmlspecialchars($filmeEditar["sinopse"] ?? "") ?></textarea>
                    </div>

                </div>

                <div class="filmes-form-acoes">

                    <button type="submit" class="filmes-btn salvar">
                        <?= $filmeEditar ? "Salvar alterações" : "Cadastrar filme" ?>
                    </button>

                    <?php if ($filmeEditar): ?>

                        <a href="filmes.php" class="filmes-btn cancelar">
                            Cancelar edição
                        </a>

                    <?php endif; ?>

                </div>

            </form>

        </section>

        <!-- PESQUISA -->

        <section class="filmes-listagem">

            <div class="filmes-listagem-topo">

                <h2>Filmes cadastrados</h2>

                <form method="GET" action="filmes.php" class="filmes-pesquisa" id="formPesquisa">

                    <input type="text"
                        name="pesquisa"
                        placeholder="Pesquisar por título..."
                        value="<?= htmlspecialchars($pesquisa) ?>">

                    <button type="submit">Pesquisar</button>

                    <?php if ($pesquisa !== ""): ?>

                        <a href="filmes.php" id="btnLimparPesquisa">Limpar</a>

                    <?php endif; ?>

                </form>

            </div>

            <div class="filmes-tabela-container">

                <table class="filmes-tabela">

                    <thead>

                        <tr>
                            <th>ID</th>
                            <th>Filme</th>
                            <th>Gênero</th>
                            <th>Ano</th>
                            <th>Preço</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if (count($filmes) > 0): ?>

                            <?php foreach ($filmes as $filme): ?>

                                <tr>

                                    <td>
                                        <?= (int)$filme["id_filme"] ?>
                                    </td>

                                    <td class="filmes-identificacao">

                                        <?php if (!empty($filme["capa"])): ?>

                                            <img
                                                src="<?= htmlspecialchars($filme["capa"]) ?>"
                                                alt="Capa"
                                                class="filmes-miniatura">

                                        <?php endif; ?>

                                        <strong>
                                            <?= htmlspecialchars($filme["titulo"]) ?>
                                        </strong>

                                    </td>

                                    <td>
                                        <?= htmlspecialchars($filme["genero"]) ?>
                                    </td>

                                    <td>
                                        <?= (int)$filme["ano_lancamento"] ?>
                                    </td>

                                    <td>
                                        R$ <?= number_format(
                                            (float)$filme["preco_aluguel"],
                                            2,
                                            ",",
                                            "."
                                        ) ?>
                                    </td>

                                    <td>

                                        <?php if ($filme["disponivel"] == 1): ?>

                                            <span class="filmes-status disponivel">
                                                Disponível
                                            </span>

                                        <?php else: ?>

                                            <span class="filmes-status indisponivel">
                                                Indisponível
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td class="filmes-acoes">

                                        <a
                                            href="filmes.php?editar=<?= (int)$filme["id_filme"] ?>"
                                            class="filmes-btn-editar">

                                            Editar

                                        </a>

                                        <form method="POST"
                                            action="filmes.php"
                                            onsubmit="return confirmarDisponibilidade(
                                                <?= $filme['disponivel'] == 1
                                                    ? "'desativar'"
                                                    : "'ativar'" ?>
                                            )">

                                            <input type="hidden"
                                                name="csrf_token"
                                                value="<?= htmlspecialchars($csrfToken) ?>">

                                            <input type="hidden"
                                                name="acao"
                                                value="alterar_disponibilidade">

                                            <input type="hidden"
                                                name="id_filme"
                                                value="<?= (int)$filme["id_filme"] ?>">

                                            <?php if ($filme["disponivel"] == 1): ?>

                                                <button type="submit"
                                                        class="filmes-btn-desativar">
                                                    Desativar
                                                </button>

                                            <?php else: ?>

                                                <button type="submit"
                                                        class="filmes-btn-ativar">
                                                    Ativar
                                                </button>

                                            <?php endif; ?>

                                        </form>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7" class="filmes-vazio">
                                    Nenhum filme encontrado.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

    <script src="assets/JS/filmes.js" defer></script>
    
    <?php include "footer.php"; ?>
</body>
</html>