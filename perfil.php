<?php
session_start();

require_once "includes/config.php";

// Verifica se o usuário está logado
if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION["id_usuario"];

$mensagem = "";
$tipo_mensagem = "";

// Token de segurança CSRF
if (!isset($_SESSION["token_perfil"])) {
    $_SESSION["token_perfil"] = bin2hex(random_bytes(32));
}

$token = $_SESSION["token_perfil"];

// ======================================================
// BUSCA OS DADOS DO USUÁRIO E ENDEREÇO
// ======================================================

$sql = "SELECT
            u.id_usuario,
            u.nome,
            u.email,
            u.telefone_cliente,
            u.data_nascimento,
            u.id_endereco,
            e.cep,
            e.logradouro,
            e.numero,
            e.complemento,
            e.bairro,
            e.cidade,
            e.uf
        FROM usuario u
        LEFT JOIN enderecos e
            ON u.id_endereco = e.id_endereco
        WHERE u.id_usuario = :id_usuario
          AND u.ativo = 1";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":id_usuario" => $id_usuario
]);

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Se o usuário não existir ou estiver inativo
if (!$usuario) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// ======================================================
// PROCESSAMENTO DO FORMULÁRIO
// ======================================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verifica o token de segurança
    if (
        !isset($_POST["token"]) ||
        !is_string($_POST["token"]) ||
        !hash_equals($_SESSION["token_perfil"], $_POST["token"])
    ) {

        $mensagem = "Solicitação inválida. Atualize a página e tente novamente.";
        $tipo_mensagem = "erro";

    } else {

        $acao = $_POST["acao"] ?? "";

        // ==================================================
        // ATUALIZAR PERFIL
        // ==================================================

        if ($acao === "atualizar_perfil") {

            $nome = trim($_POST["nome"] ?? "");

            $telefone = preg_replace(
                "/\D/",
                "",
                $_POST["telefone_cliente"] ?? ""
            );

            $data_nascimento = $_POST["data_nascimento"] ?? "";

            $erros = [];

            // ==================================================
            // VALIDAÇÃO DO NOME
            // ==================================================

            if (strlen($nome) < 3 || strlen($nome) > 50) {
                $erros[] = "O nome deve ter entre 3 e 50 caracteres.";
            }

            // ==================================================
            // VALIDAÇÃO DO TELEFONE
            // ==================================================

            if (!in_array(strlen($telefone), [10, 11])) {
                $erros[] = "Informe um telefone válido.";
            }

            // ==================================================
            // VALIDAÇÃO DA DATA DE NASCIMENTO
            // ==================================================

            $data = DateTime::createFromFormat(
                "Y-m-d",
                $data_nascimento
            );

            if (
                !$data ||
                $data->format("Y-m-d") !== $data_nascimento ||
                $data_nascimento > date("Y-m-d") ||
                $data_nascimento < "1900-01-01"
            ) {
                $erros[] = "Informe uma data de nascimento válida.";
            }

            // ==================================================
            // VALIDAÇÃO DO ENDEREÇO
            // ==================================================

            $cep = preg_replace(
                "/\D/",
                "",
                $_POST["cep"] ?? ""
            );

            $logradouro = trim($_POST["logradouro"] ?? "");

            $numero = trim($_POST["numero"] ?? "");

            $complemento = trim($_POST["complemento"] ?? "");

            if ($complemento === "") {
                $complemento = null;
            }

            $bairro = trim($_POST["bairro"] ?? "");

            $cidade = trim($_POST["cidade"] ?? "");

            $uf = strtoupper(trim($_POST["uf"] ?? ""));

            // Transforma complemento vazio em NULL
            $complemento = $complemento !== ""
                ? $complemento
                : null;

            $remover_endereco = isset($_POST["remover_endereco"]);

            // Campos que indicam se o endereço foi preenchido
            $campos_endereco = [
                $cep,
                $logradouro,
                $numero,
                $bairro,
                $cidade,
                $uf
            ];

            $endereco_preenchido = false;

            foreach ($campos_endereco as $campo) {

                if ($campo !== "") {
                    $endereco_preenchido = true;
                    break;
                }
            }

            // Se começou a preencher o endereço,
            // valida os campos obrigatórios
            if ($endereco_preenchido) {

                // CEP
                if (strlen($cep) !== 8) {
                    $erros[] = "Informe um CEP válido.";
                }

                // Logradouro
                if ($logradouro === "") {
                    $erros[] = "Informe o logradouro.";
                }

                // Número
                if ($numero === "") {
                    $numero = "S/N";
                }

                // Bairro
                if ($bairro === "") {
                    $erros[] = "Informe o bairro.";
                }

                // Cidade
                if ($cidade === "") {
                    $erros[] = "Informe a cidade.";
                }

                // UF
                if (!preg_match("/^[A-Z]{2}$/", $uf)) {
                    $erros[] = "Informe uma UF válida.";
                }

                // Limites de caracteres
                if (strlen($logradouro) > 120) {
                    $erros[] = "O logradouro é muito longo.";
                }

                if (strlen($numero) > 20) {
                    $erros[] = "O número é muito longo.";
                }

                if (strlen($complemento ?? "") > 100) {
                    $erros[] = "O complemento é muito longo.";
                }

                if (strlen($bairro) > 80) {
                    $erros[] = "O bairro é muito longo.";
                }

                if (strlen($cidade) > 80) {
                    $erros[] = "A cidade é muito longa.";
                }
            }

            // ==================================================
            // SALVAMENTO
            // ==================================================

            if (empty($erros)) {

                try {

                    // Inicia a transação
                    $pdo->beginTransaction();

                    // Mantém o endereço atual
                    $id_endereco = $usuario["id_endereco"];

                    // ==================================================
                    // REMOVER ENDEREÇO
                    // ==================================================

                    if ($remover_endereco) {

                        $id_endereco = null;

                    }

                    // ==================================================
                    // CADASTRAR OU ATUALIZAR ENDEREÇO
                    // ==================================================

                    elseif ($endereco_preenchido) {

                        // Procura se já existe um endereço igual
                        $sql_endereco = "SELECT id_endereco
                                        FROM enderecos
                                        WHERE REPLACE(cep, '-', '') = :cep
                                        AND logradouro = :logradouro
                                        AND numero = :numero
                                        AND complemento <=> :complemento
                                        AND bairro = :bairro
                                        AND cidade = :cidade
                                        AND uf = :uf
                                        AND ativo = 1
                                        LIMIT 1";
                                        
                        $stmt_endereco = $pdo->prepare($sql_endereco);

                        $stmt_endereco->execute([
                            ":cep" => $cep,
                            ":logradouro" => $logradouro,
                            ":numero" => $numero,
                            ":complemento" => $complemento,
                            ":bairro" => $bairro,
                            ":cidade" => $cidade,
                            ":uf" => $uf
                        ]);

                        $endereco_existente = $stmt_endereco->fetch(
                            PDO::FETCH_ASSOC
                        );

                        // Se encontrou endereço igual,
                        // reutiliza o ID existente
                        if ($endereco_existente) {

                            $id_endereco = $endereco_existente["id_endereco"];

                        } else {

                            // ==================================================
                            // CADASTRAR NOVO ENDEREÇO
                            // ==================================================

                            $sql_novo_endereco = "INSERT INTO enderecos
                                (
                                    cep,
                                    logradouro,
                                    numero,
                                    complemento,
                                    bairro,
                                    cidade,
                                    uf,
                                    ativo
                                )
                                VALUES
                                (
                                    :cep,
                                    :logradouro,
                                    :numero,
                                    :complemento,
                                    :bairro,
                                    :cidade,
                                    :uf,
                                    1
                                )";

                            $stmt_novo_endereco = $pdo->prepare(
                                $sql_novo_endereco
                            );

                            $stmt_novo_endereco->execute([
                                ":cep" => $cep,
                                ":logradouro" => $logradouro,
                                ":numero" => $numero,
                                ":complemento" => $complemento,
                                ":bairro" => $bairro,
                                ":cidade" => $cidade,
                                ":uf" => $uf
                            ]);

                            // Obtém o ID do novo endereço
                            $id_endereco = $pdo->lastInsertId();
                        }
                    }

                    // ==================================================
                    // ATUALIZAR USUÁRIO
                    // ==================================================

                    $sql_atualizar = "UPDATE usuario
                                       SET nome = :nome,
                                           telefone_cliente = :telefone,
                                           data_nascimento = :data_nascimento,
                                           id_endereco = :id_endereco
                                     WHERE id_usuario = :id_usuario";

                    $stmt_atualizar = $pdo->prepare($sql_atualizar);

                    $stmt_atualizar->execute([
                        ":nome" => $nome,
                        ":telefone" => $telefone,
                        ":data_nascimento" => $data_nascimento,
                        ":id_endereco" => $id_endereco,
                        ":id_usuario" => $id_usuario
                    ]);

                    // Confirma todas as alterações
                    $pdo->commit();

                    // Atualiza o nome na sessão
                    $_SESSION["nome"] = $nome;

                    // Gera um novo token
                    $_SESSION["token_perfil"] = bin2hex(
                        random_bytes(32)
                    );

                    // Mensagem de sucesso
                    $_SESSION["mensagem_perfil"] =
                        "Perfil atualizado com sucesso!";

                    $_SESSION["tipo_mensagem_perfil"] = "sucesso";

                    // Redireciona para evitar reenvio do formulário
                    header("Location: perfil.php");
                    exit;

                } catch (PDOException $e) {

                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }

                    $mensagem = "Erro no banco: " . $e->getMessage();
                    $tipo_mensagem = "erro";
                }

            } else {

                // Exibe os erros de validação
                $mensagem = implode("<br>", $erros);
                $tipo_mensagem = "erro";
            }
        }
    }
}

// ======================================================
// MENSAGENS APÓS REDIRECIONAMENTO
// ======================================================

if (isset($_SESSION["mensagem_perfil"])) {

    $mensagem = $_SESSION["mensagem_perfil"];

    $tipo_mensagem = $_SESSION["tipo_mensagem_perfil"];

    unset(
        $_SESSION["mensagem_perfil"],
        $_SESSION["tipo_mensagem_perfil"]
    );
}

// ======================================================
// BUSCA OS DADOS ATUALIZADOS
// ======================================================

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":id_usuario" => $id_usuario
]);

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// ======================================================
// EXIBIÇÃO
// ======================================================
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MovieFlix - Perfil</title>

    <link rel="stylesheet" href="assets/CSS/style.css">

    <script src="assets/JS/script.js" defer></script>

    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

<?php include 'header.php'; ?>

<main class="perfil-area">

    <section class="perfil-container">

        <h1>Meu Perfil</h1>

        <p class="perfil-descricao">
            Gerencie suas informações pessoais e sua conta MovieFlix.
        </p>

        <!-- MENSAGEM -->

        <?php if ($mensagem !== ""): ?>

            <div class="perfil-mensagem <?= htmlspecialchars($tipo_mensagem) ?>">
                <?= $mensagem ?>
            </div>

        <?php endif; ?>

        <!-- ============================================= -->
        <!-- FORMULÁRIO DE PERFIL -->
        <!-- ============================================= -->

        <form
            action="perfil.php"
            method="POST"
            class="perfil-form"
        >

            <!-- Token CSRF -->

            <input
                type="hidden"
                name="token"
                value="<?= htmlspecialchars($token) ?>"
            >

            <!-- Ação -->

            <input
                type="hidden"
                name="acao"
                value="atualizar_perfil"
            >

            <!-- ============================================= -->
            <!-- INFORMAÇÕES PESSOAIS -->
            <!-- ============================================= -->

            <div class="perfil-secao">

                <h2>Informações pessoais</h2>

                <div class="perfil-campos">

                    <!-- Nome -->

                    <div class="perfil-campo">

                        <label for="nome">
                            Nome completo
                        </label>

                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            maxlength="50"
                            required
                            value="<?= htmlspecialchars($usuario["nome"]) ?>"
                        >

                    </div>

                    <!-- E-mail -->

                    <div class="perfil-campo">

                        <label for="email">
                            E-mail
                        </label>

                        <input
                            type="email"
                            id="email"
                            value="<?= htmlspecialchars($usuario["email"]) ?>"
                            disabled
                        >

                        <small>
                            O e-mail utilizado no login não pode ser alterado aqui.
                        </small>

                    </div>

                    <!-- Telefone -->

                    <div class="perfil-campo">

                        <label for="telefone_cliente">
                            Telefone
                        </label>

                        <input
                            type="tel"
                            id="telefone_cliente"
                            name="telefone_cliente"
                            maxlength="15"
                            required
                            value="<?= htmlspecialchars($usuario["telefone_cliente"]) ?>"
                        >

                    </div>

                    <!-- Data de nascimento -->

                    <div class="perfil-campo">

                        <label for="data_nascimento">
                            Data de nascimento
                        </label>

                        <input
                            type="date"
                            id="data_nascimento"
                            name="data_nascimento"
                            required
                            value="<?= htmlspecialchars($usuario["data_nascimento"]) ?>"
                        >

                    </div>

                </div>

            </div>

            <!-- ============================================= -->
            <!-- ENDEREÇO -->
            <!-- ============================================= -->

            <div class="perfil-secao">

                <h2>Meu endereço</h2>

                <p class="perfil-ajuda">
                    Preencha os campos abaixo para cadastrar ou atualizar seu endereço.
                </p>

                <div class="perfil-campos">

                    <!-- CEP -->

                    <div class="perfil-campo">

                        <label for="cep">
                            CEP
                        </label>

                        <input
                            type="text"
                            id="cep"
                            name="cep"
                            maxlength="9"
                            placeholder="00000-000"
                            value="<?= htmlspecialchars($usuario["cep"] ?? "") ?>"
                        >

                    </div>

                    <!-- Logradouro -->

                    <div class="perfil-campo perfil-campo-largo">

                        <label for="logradouro">
                            Rua / Avenida
                        </label>

                        <input
                            type="text"
                            id="logradouro"
                            name="logradouro"
                            maxlength="120"
                            placeholder="Nome da rua"
                            value="<?= htmlspecialchars($usuario["logradouro"] ?? "") ?>"
                        >

                    </div>

                    <!-- Número -->

                    <div class="perfil-campo">

                        <label for="numero">
                            Número
                        </label>

                        <input
                            type="text"
                            id="numero"
                            name="numero"
                            maxlength="20"
                            placeholder="Nº"
                            value="<?= htmlspecialchars($usuario["numero"] ?? "") ?>"
                        >

                    </div>

                    <!-- Complemento -->

                    <div class="perfil-campo">

                        <label for="complemento">
                            Complemento
                        </label>

                        <input
                            type="text"
                            id="complemento"
                            name="complemento"
                            maxlength="100"
                            placeholder="Apartamento, bloco..."
                            value="<?= htmlspecialchars($usuario["complemento"] ?? "") ?>"
                        >

                    </div>

                    <!-- Bairro -->

                    <div class="perfil-campo">

                        <label for="bairro">
                            Bairro
                        </label>

                        <input
                            type="text"
                            id="bairro"
                            name="bairro"
                            maxlength="80"
                            value="<?= htmlspecialchars($usuario["bairro"] ?? "") ?>"
                        >

                    </div>

                    <!-- Cidade -->

                    <div class="perfil-campo">

                        <label for="cidade">
                            Cidade
                        </label>

                        <input
                            type="text"
                            id="cidade"
                            name="cidade"
                            maxlength="80"
                            value="<?= htmlspecialchars($usuario["cidade"] ?? "") ?>"
                        >

                    </div>

                    <!-- Estado -->

                    <div class="perfil-campo">

                        <label for="uf">
                            Estado (UF)
                        </label>

                        <input
                            type="text"
                            id="uf"
                            name="uf"
                            maxlength="2"
                            placeholder="PE"
                            value="<?= htmlspecialchars($usuario["uf"] ?? "") ?>"
                        >

                    </div>

                </div>

                <!-- Remover endereço -->

                <?php if (!empty($usuario["id_endereco"])): ?>

                    <label class="perfil-checkbox perfil-remover-endereco">

                        <input
                            type="checkbox"
                            name="remover_endereco"
                            value="1"
                        >

                        Remover meu endereço cadastrado

                    </label>

                <?php endif; ?>

            </div>

            <!-- ============================================= -->
            <!-- BOTÃO SALVAR -->
            <!-- ============================================= -->

            <button
                type="submit"
                class="perfil-botao"
            >
                Salvar alterações
            </button>

        </form>

    </section>

</main>

<?php include 'footer.php'; ?>

</body>
</html>