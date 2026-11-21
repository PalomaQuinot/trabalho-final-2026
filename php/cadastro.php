<?php
require_once(__DIR__ . "/conexao.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../html/cadastro.html");
    exit();
}

$nome = trim($_POST['nome'] ?? '');
$sobrenome = trim($_POST['sobrenome'] ?? '');
$idade = filter_input(INPUT_POST, 'idade', FILTER_VALIDATE_INT);
$email = strtolower(trim($_POST['email'] ?? ''));
$senha = $_POST['senha'] ?? '';

if ($idade === false || $idade === null) {
    mysqli_close($conexao);
    header("Location: ../html/cadastro.html?erro=idade");
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    mysqli_close($conexao);
    header("Location: ../html/cadastro.html?erro=email_invalido");
    exit();
}

$verifica = mysqli_prepare(
    $conexao,
    "SELECT pk_codigo_aluno FROM aluno WHERE email = ? LIMIT 1"
);

if (!$verifica) {
    mysqli_close($conexao);
    header("Location: ../html/cadastro.html?erro=cadastro");
    exit();
}

mysqli_stmt_bind_param($verifica, "s", $email);
mysqli_stmt_execute($verifica);
mysqli_stmt_store_result($verifica);

if (mysqli_stmt_num_rows($verifica) > 0) {
    mysqli_stmt_close($verifica);
    mysqli_close($conexao);
    header(
    
    "Location: ../html/login.html?" .
    http_build_query([
        'email' => $email,
        'erro' => 'email_existente'
    ])
);
    exit();
}

mysqli_stmt_close($verifica);

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

$query = "INSERT INTO aluno (nome, sobrenome, idade, email, senha)
          VALUES (?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conexao, $query);

if (!$stmt) {
    mysqli_close($conexao);
    header("Location: ../html/cadastro.html?erro=cadastro");
    exit();
}

mysqli_stmt_bind_param(
    $stmt,
    "ssiss",
    $nome,
    $sobrenome,
    $idade,
    $email,
    $senhaHash
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conexao);

    header("Location: ../index.html");
    exit();
}

if (mysqli_stmt_errno($stmt) === 1062) {
    mysqli_stmt_close($stmt);
    mysqli_close($conexao);
    header(
    
    "Location: ../html/login.html?" .
    http_build_query([
        'email' => $email,
        'erro' => 'email_existente'
    ])
);
    exit();
}

mysqli_stmt_close($stmt);
mysqli_close($conexao);

header("Location: ../html/cadastro.html?erro=cadastro");
exit();