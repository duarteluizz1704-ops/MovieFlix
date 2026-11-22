
<?php

/**
 * cadastro.php
 *
 * Tela e processamento do cadastro de novos usuários.
 * Recebe nome, e-mail, telefone, data de nascimento,
 * plano e senha por POST.
 *
 * Valida os dados no servidor e grava o usuário
 * utilizando INSERT preparado e password_hash().
 *
 * O endereço será cadastrado posteriormente
 * na página de perfil do usuário.
 */

require_once "includes/config.php";

// Escape de saída
function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, "UTF-8");
}

// Lê um campo do POST como texto
function campoPost(string $nome): string
{
    $valor = $_POST[$nome] ?? "";

    return is_string($valor) ? trim($valor) : "";
}

// Mensagem de erro abaixo de um campo
function erroCampo(array $erros, string $campo): string
{
    if (!isset($erros[$campo])) {
        return "";
    }

    return '<small class="erro-campo" id="erro-' . e($campo) . '">'
        . e($erros[$campo])
        . '</small>';
}

// Valores do formulário
$valores = [
    "nome" => "",
    "email" => "",
    "telefone" => "",
    "data_nascimento" => "",
    "id_plano" => ""
];

$erros = [];
$erroGeral = "";
$planos = [];

// Consulta os planos ativos
try {

    $consulta = $pdo->query(
        "SELECT id_plano, nome
         FROM planos
         WHERE ativo = 1
         ORDER BY id_plano"
    );

    $planos = $consulta->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    error_log("cadastro.php (planos): " . $e->getMessage());

    $erroGeral = "Não foi possível carregar os planos. Tente novamente mais tarde.";

}

// Verifica se existem planos disponíveis
$referenciasOk = count($planos) > 0;

if (!$referenciasOk && $erroGeral === "") {

    $erroGeral = "Cadastro temporariamente indisponível: não há planos ativos.";

}

// IDs de planos válidos
$idsPlanosValidos = array_map(
    "intval",
    array_column($planos, "id_plano")
);

// Processamento do formulário
if ($_SERVER["REQUEST_METHOD"] === "POST" && $referenciasOk) {

    $nome = campoPost("nome");
    $email = campoPost("email");
    $telefoneDigitado = campoPost("telefone_cliente");
    $dataNascimento = campoPost("data_nascimento");
    $idPlano = campoPost("id_plano");

    // Senhas não são devolvidas ao formulário
    $senha = is_string($_POST["senha"] ?? null)
        ? $_POST["senha"]
        : "";

    $confirmarSenha = is_string($_POST["confirmar_senha"] ?? null)
        ? $_POST["confirmar_senha"]
        : "";

    // Guarda somente números no telefone
    $telefone = preg_replace("/\D+/", "", $telefoneDigitado);

    // Preserva os dados não sensíveis
    $valores = [
        "nome" => $nome,
        "email" => $email,
        "telefone" => $telefoneDigitado,
        "data_nascimento" => $dataNascimento,
        "id_plano" => $idPlano
    ];

    // Nome
    if ($nome === "") {

        $erros["nome"] = "Informe seu nome.";

    } elseif (mb_strlen($nome, "UTF-8") < 3) {

        $erros["nome"] = "O nome deve ter pelo menos 3 caracteres.";

    } elseif (mb_strlen($nome, "UTF-8") > 50) {

        $erros["nome"] = "O nome deve ter no máximo 50 caracteres.";

    }

    // E-mail
    if ($email === "") {

        $erros["email"] = "Informe seu e-mail.";

    } elseif (
        mb_strlen($email, "UTF-8") > 255 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {

        $erros["email"] = "Digite um e-mail válido.";

    }

    // Telefone
    if ($telefoneDigitado === "") {

        $erros["telefone_cliente"] = "Informe seu telefone.";

    } elseif (!preg_match("/^\d{10,11}$/", $telefone)) {

        $erros["telefone_cliente"] = "Digite o telefone com DDD (10 ou 11 números).";

    }

    // Data de nascimento
    $data = DateTime::createFromFormat("Y-m-d", $dataNascimento);

    if ($dataNascimento === "") {

        $erros["data_nascimento"] = "Informe sua data de nascimento.";

    } elseif (!$data || $data->format("Y-m-d") !== $dataNascimento) {

        $erros["data_nascimento"] = "Data de nascimento inválida.";

    } elseif ($data > new DateTime("today")) {

        $erros["data_nascimento"] = "A data de nascimento não pode estar no futuro.";

    } elseif ($data < new DateTime("1900-01-01")) {

        $erros["data_nascimento"] = "Data de nascimento inválida.";

    }

    // Plano
    $planoInteiro = filter_var($idPlano, FILTER_VALIDATE_INT);

    if ($idPlano === "") {

        $erros["id_plano"] = "Selecione um plano.";

    } elseif (
        $planoInteiro === false ||
        !in_array($planoInteiro, $idsPlanosValidos, true)
    ) {

        $erros["id_plano"] = "Plano inválido. Escolha uma das opções da lista.";

    }

    // Senha
    if ($senha === "") {

        $erros["senha"] = "Informe uma senha.";

    } elseif (strlen($senha) < 8) {

        $erros["senha"] = "A senha deve ter pelo menos 8 caracteres.";

    } elseif (strlen($senha) > 72) {

        $erros["senha"] = "A senha deve ter no máximo 72 caracteres.";

    }

    // Confirmação de senha
    if ($confirmarSenha === "") {

        $erros["confirmar_senha"] = "Confirme sua senha.";

    } elseif ($senha !== $confirmarSenha) {

        $erros["confirmar_senha"] = "As senhas não são iguais.";

    }

    // Grava somente se não houver erros
    if (!$erros) {

        try {

            // Verifica e-mail duplicado
            $consulta = $pdo->prepare(
                "SELECT id_usuario
                 FROM usuario
                 WHERE email = :email
                 LIMIT 1"
            );

            $consulta->execute([
                ":email" => $email
            ]);

            if ($consulta->fetch(PDO::FETCH_ASSOC)) {

                $erros["email"] = "Este e-mail já está cadastrado.";

            } else {

                $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

                // O tipo de usuário não vem do formulário.
                // O banco utiliza o padrão 'cliente'.
                // id_endereco fica NULL até ser preenchido no perfil.
                $consulta = $pdo->prepare(
                    "INSERT INTO usuario
                        (nome, email, telefone_cliente, data_nascimento,
                         senha, id_plano)
                     VALUES
                        (:nome, :email, :telefone, :data_nascimento,
                         :senha, :id_plano)"
                );

                $consulta->execute([
                    ":nome" => $nome,
                    ":email" => $email,
                    ":telefone" => $telefone,
                    ":data_nascimento" => $dataNascimento,
                    ":senha" => $senhaHash,
                    ":id_plano" => $planoInteiro
                ]);

                // Redireciona após o cadastro
                $_SESSION["sucesso_cadastro"] =
                    "Cadastro realizado com sucesso! Faça login para entrar.";

                header("Location: login.php");
                exit;

            }

        } catch (PDOException $e) {

            error_log("cadastro.php (insert): " . $e->getMessage());

            $codigoMySql = $e->errorInfo[1] ?? 0;

            if ($codigoMySql === 1062) {

                $erros["email"] = "Este e-mail já está cadastrado.";

            } else {

                $erroGeral = "Não foi possível realizar o cadastro. Tente novamente.";

            }

        }

    }

}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MovieFlix - Cadastro</title>

    <link rel="stylesheet" href="assets/CSS/style.css">

    <script src="assets/JS/script.js" defer></script>

    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

    <header>

        <div class="logo">

            <img src="assets/IMG/logo1.png" alt="">

            <div class="movieflix">

                <h2>
                    <span class="movie">Movie</span><span class="flix">Flix</span>
                </h2>

                <p>Alugue.Assista.Avalie</p>

            </div>

        </div>

        <nav class="site-nav">

            <a href="login.php" class="login-nav">
                Login
            </a>

        </nav>

    </header>

    <main class="cadastro-area">

        <div class="cadastro">

            <h1>Cadastre-se</h1>

            <p class="legenda-cadastro">
                Crie sua conta no MovieFlix.
            </p>

            <form id="formCadastro" method="POST" action="cadastro.php">

                <?php if ($erroGeral !== ""): ?>

                    <p class="mensagem-erro" role="alert">
                        <?= e($erroGeral) ?>
                    </p>

                <?php endif; ?>

                <!-- Nome -->

                <div class="campo">

                    <label for="nome">Nome</label>

                    <input
                        type="text"
                        id="nome"
                        name="nome"
                        placeholder="Digite seu nome"
                        value="<?= e($valores["nome"]) ?>"
                        minlength="3"
                        maxlength="50"
                        required
                        class="<?= isset($erros["nome"]) ? "invalido" : "" ?>"
                    >

                    <?= erroCampo($erros, "nome") ?>

                </div>

                <!-- E-mail -->

                <div class="campo">

                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="nome@exemplo.com"
                        value="<?= e($valores["email"]) ?>"
                        maxlength="255"
                        required
                        class="<?= isset($erros["email"]) ? "invalido" : "" ?>"
                    >

                    <?= erroCampo($erros, "email") ?>

                </div>

                <!-- Telefone e data de nascimento -->

                <div class="campos-duplos">

                    <div class="campo">

                        <label for="telefone_cliente">Telefone</label>

                        <input
                            type="tel"
                            id="telefone_cliente"
                            autocomplete="tel"
                            name="telefone_cliente"
                            placeholder="(00) 91111-9999"
                            value="<?= e($valores["telefone"]) ?>"
                            maxlength="20"
                            required
                            class="<?= isset($erros["telefone_cliente"]) ? "invalido" : "" ?>"
                        >

                        <?= erroCampo($erros, "telefone_cliente") ?>

                    </div>

                    <div class="campo">

                        <label for="data_nascimento">Data de Nascimento</label>

                        <input
                            type="date"
                            id="data_nascimento"
                            name="data_nascimento"
                            value="<?= e($valores["data_nascimento"]) ?>"
                            min="1900-01-01"
                            max="<?= e(date("Y-m-d")) ?>"
                            required
                            class="<?= isset($erros["data_nascimento"]) ? "invalido" : "" ?>"
                        >

                        <?= erroCampo($erros, "data_nascimento") ?>

                    </div>

                </div>

                <!-- Plano -->

                <div class="campo">

                    <label for="id_plano">Plano</label>

                    <select
                        id="id_plano"
                        name="id_plano"
                        required
                        <?= $referenciasOk ? "" : "disabled" ?>
                        class="<?= isset($erros["id_plano"]) ? "invalido" : "" ?>"
                        >

                        <option value="">Selecione um plano</option>

                        <?php foreach ($planos as $plano): ?>

                            <option
                                value="<?= (int) $plano["id_plano"] ?>"
                                <?= (string) $valores["id_plano"] === (string) $plano["id_plano"] ? "selected" : "" ?>
                                >
                                <?= e($plano["nome"]) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                    <?= erroCampo($erros, "id_plano") ?>

                </div>

                <!-- Senha e confirmação -->

                <div class="campos-duplos">

                    <div class="campo">

                        <label for="senha">Senha</label>

                        <div class="campo-senha">

                            <input
                                type="password"
                                id="senha"
                                name="senha"
                                placeholder="Digite sua senha"
                                minlength="8"
                                maxlength="72"
                                required
                                class="<?= isset($erros["senha"]) ? "invalido" : "" ?>"
                            >

                            <button
                                type="button"
                                class="botao-mostrar-senha"
                                data-alvo="senha"
                                aria-label="Mostrar senha"
                            >

                                <img
                                    src="assets/IMG/verSenha.png"
                                    alt=""
                                >

                            </button>

                        </div>

                        <?= erroCampo($erros, "senha") ?>

                    </div>

                    <div class="campo">

                        <label for="confirmar_senha">Confirme sua Senha</label>

                        <div class="campo-senha">

                            <input
                                type="password"
                                id="confirmar_senha"
                                name="confirmar_senha"
                                placeholder="Confirme sua senha"
                                minlength="8"
                                maxlength="72"
                                required
                                class="<?= isset($erros["confirmar_senha"]) ? "invalido" : "" ?>"
                            >

                            <button
                                type="button"
                                class="botao-mostrar-senha"
                                data-alvo="confirmar_senha"
                                aria-label="Mostrar senha"
                            >

                                <img
                                    src="assets/IMG/verSenha.png"
                                    alt=""
                                >

                            </button>

                        </div>

                        <?= erroCampo($erros, "confirmar_senha") ?>

                    </div>

                </div>

                <!-- Botão -->

                <button
                    type="submit"
                    class="botao-cadastro"
                    <?= $referenciasOk ? "" : "disabled" ?>
                >
                    Cadastrar-se
                </button>

            </form>

        </div>

    </main>

    <?php include 'footer.php'; ?>

</body>

</html>
