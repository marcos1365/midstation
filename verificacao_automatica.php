
<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/php/conexao.php";

$consulta = $pdo->prepare(
    "SELECT id, nome, status, idade_verificada
     FROM usuarios
     WHERE id = :id
     LIMIT 1"
);

$consulta->execute([
    ":id" => $_SESSION["usuario_id"]
]);

$usuario = $consulta->fetch();

if (!$usuario || $usuario["status"] !== "ativo") {
    session_unset();
    session_destroy();

    header("Location: login.php");
    exit;
}

if ((int) $usuario["idade_verificada"] === 1) {
    header("Location: index.php");
    exit;
}

$_SESSION["usuario_nome"] = $usuario["nome"];

$_SESSION["token_verificacao_automatica"] = bin2hex(random_bytes(32));

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Verificação automática - Meacompanhe</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <header class="cabecalho">

        <a href="index.php" class="logo">
            M<span>ea</span>companhe
        </a>

    </header>

    <main class="container-verificacao">

        <h1>Verificação automática de idade</h1>

        <p>
            Posicione seu rosto diante da câmera e mantenha-o visível
            durante a análise.
        </p>

        <div class="area-camera">

            <video
                id="camera"
                autoplay
                muted
                playsinline>
            </video>

        </div>

        <p id="resultado">
            Clique no botão abaixo para iniciar.
        </p>

        <p id="leituras">
            Leituras: 0/10
        </p>

        <div class="botoes-verificacao">

            <button type="button" id="iniciar">
                Iniciar verificação
            </button>

            <button type="button" id="parar" disabled>
                Cancelar
            </button>

        </div>

    </main>

    <script src="js/face-api.min.js"></script>

</body>

</html>
