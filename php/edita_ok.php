<?php
require_once(__DIR__ . "/autorizacao.php");
exigirAdministrador();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['admin_flash'] = [
        'tipo' => 'erro',
        'mensagem' => 'Não foi possível atualizar o cadastro.'
    ];
    header("Location: lista.php");
    exit();
}

require_once(__DIR__ . "/conexao.php");

$mensagem = 'Preencha todos os campos corretamente, incluindo um e-mail válido.';
$sucesso = false;
$COD_ALUNO = filter_var($_POST['pk_codigo_aluno'] ?? null, FILTER_VALIDATE_INT);
$NOME = trim($_POST['nome'] ?? '');
$SOBRENOME = trim($_POST['sobrenome'] ?? '');
$IDADE = filter_var($_POST['idade'] ?? null, FILTER_VALIDATE_INT);
$EMAIL = strtolower(trim($_POST['email'] ?? ''));

if (
    $COD_ALUNO !== false &&
    $COD_ALUNO === (int)($_SESSION['aluno_id'] ?? 0) &&
    !hash_equals(EMAIL_ADMIN_CADASTROS, $EMAIL)
) {
    $mensagem = 'O e-mail da conta administradora não pode ser alterado.';
} elseif (
    $COD_ALUNO !== false && $COD_ALUNO > 0 &&
    $IDADE !== false && $IDADE > 0 &&
    $NOME !== '' && $SOBRENOME !== '' &&
    filter_var($EMAIL, FILTER_VALIDATE_EMAIL)
) {
    $verifica = mysqli_prepare(
        $conexao,
        "SELECT pk_codigo_aluno FROM aluno WHERE email = ? AND pk_codigo_aluno <> ? LIMIT 1"
    );

    if ($verifica) {
        mysqli_stmt_bind_param($verifica, "si", $EMAIL, $COD_ALUNO);
        $verificacaoExecutada = mysqli_stmt_execute($verifica);
        mysqli_stmt_store_result($verifica);

        if ($verificacaoExecutada && mysqli_stmt_num_rows($verifica) > 0) {
            $mensagem = 'Esse e-mail já está sendo usado por outro cadastro.';
        } elseif (!$verificacaoExecutada) {
            $mensagem = 'Não foi possível verificar o e-mail informado.';
        } else {
            $sql = "UPDATE aluno
                    SET nome = ?, sobrenome = ?, idade = ?, email = ?
                    WHERE pk_codigo_aluno = ?";
            $stmt = mysqli_prepare($conexao, $sql);

            if ($stmt) {
                mysqli_stmt_bind_param(
                    $stmt,
                    "ssisi",
                    $NOME,
                    $SOBRENOME,
                    $IDADE,
                    $EMAIL,
                    $COD_ALUNO
                );
                $sucesso = mysqli_stmt_execute($stmt);
                $mensagem = $sucesso
                    ? 'Cadastro atualizado com sucesso!'
                    : 'Não foi possível atualizar o cadastro.';
                mysqli_stmt_close($stmt);
            } else {
                $mensagem = 'Não foi possível preparar a atualização do cadastro.';
            }
        }

        mysqli_stmt_close($verifica);
    } else {
        $mensagem = 'Não foi possível verificar o e-mail informado.';
    }
}

mysqli_close($conexao);
$_SESSION['admin_flash'] = [
    'tipo' => $sucesso ? 'sucesso' : 'erro',
    'mensagem' => $mensagem
];

$urlLista = 'lista.php';
if (!empty($_POST['paginaAnterior'])) {
    $paginaAnterior = trim($_POST['paginaAnterior']);
    $urlLista .= '?paginaAnterior=' . rawurlencode($paginaAnterior);
} elseif ($COD_ALUNO !== false && $COD_ALUNO > 0) {
    $paginaAnterior = 'edita.php?pk_codigo_aluno=' . $COD_ALUNO;
    $urlLista .= '?paginaAnterior=' . rawurlencode($paginaAnterior);
}

header("Location: " . $urlLista);
exit();
