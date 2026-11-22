<?php
session_start();
require_once(__DIR__ . "/conexao.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../html/login.html");
    exit();
}

$emailInformado = trim($_POST['email'] ?? '');
$email = filter_var($emailInformado, FILTER_VALIDATE_EMAIL);
$senha = $_POST['senha'] ?? '';

if (!$email || $senha === '') {
    header(
        "Location: ../html/login.html?" .
        http_build_query([
            'erro' => 'credenciais',
            'email' => $emailInformado
        ])
    );
    exit();
}

$sql = "SELECT pk_codigo_aluno, nome, senha
        FROM aluno
        WHERE email = ?
        LIMIT 1";

$stmt = mysqli_prepare($conexao, $sql);

if (!$stmt) {
    mysqli_close($conexao);
    http_response_code(500);
    exit("Não foi possível processar o login.");
}

mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $id, $nome, $senhaHash);

$contaEncontrada = mysqli_stmt_fetch($stmt);

if ($contaEncontrada && password_verify($senha, $senhaHash)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conexao);

    session_regenerate_id(true);
    $_SESSION['aluno_id'] = $id;
    $_SESSION['aluno_nome'] = $nome;
    $_SESSION['aluno_email'] = strtolower($email);

    header("Location: ../index.html");
    exit();
}

mysqli_stmt_close($stmt);
mysqli_close($conexao);

header(
    "Location: ../html/login.html?" .
    http_build_query([
        'erro' => 'credenciais',
        'email' => $emailInformado
    ])
);
exit();