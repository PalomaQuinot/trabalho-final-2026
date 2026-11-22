<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once(__DIR__ . "/autorizacao.php");
$cadastroFeitoPorAdministrador = usuarioEhAdministrador();

function retornarListaAposCadastroAdmin($tipo, $mensagem, $paginaAnterior): void
{
    $_SESSION['admin_flash'] = [
        'tipo' => $tipo,
        'mensagem' => $mensagem
    ];

    $urlLista = 'lista.php';
    if (is_string($paginaAnterior) && trim($paginaAnterior) !== '') {
        $urlLista .= '?paginaAnterior=' . rawurlencode(trim($paginaAnterior));
    }

    header("Location: " . $urlLista);
    exit();
}

require_once(__DIR__ . "/conexao.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../html/cadastro.html");
    exit();
}

$paginaAnterior = $_POST['paginaAnterior'] ?? null;
$nome = trim($_POST['nome'] ?? '');
$sobrenome = trim($_POST['sobrenome'] ?? '');
$idade = filter_input(INPUT_POST, 'idade', FILTER_VALIDATE_INT);
$email = strtolower(trim($_POST['email'] ?? ''));
$senha = $_POST['senha'] ?? '';

if ($idade === false || $idade === null) {
    mysqli_close($conexao);
    if ($cadastroFeitoPorAdministrador) {
        retornarListaAposCadastroAdmin(
            'erro',
            'Informe uma idade válida para o novo usuário.',
            $paginaAnterior
        );
    }
    header("Location: ../html/cadastro.html?erro=idade");
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    mysqli_close($conexao);
    if ($cadastroFeitoPorAdministrador) {
        retornarListaAposCadastroAdmin(
            'erro',
            'Informe um e-mail válido para o novo usuário.',
            $paginaAnterior
        );
    }
    header("Location: ../html/cadastro.html?erro=email_invalido");
    exit();
}

$verifica = mysqli_prepare(
    $conexao,
    "SELECT pk_codigo_aluno FROM aluno WHERE email = ? LIMIT 1"
);

if (!$verifica) {
    mysqli_close($conexao);
    if ($cadastroFeitoPorAdministrador) {
        retornarListaAposCadastroAdmin(
            'erro',
            'Não foi possível verificar o e-mail informado.',
            $paginaAnterior
        );
    }
    header("Location: ../html/cadastro.html?erro=cadastro");
    exit();
}

mysqli_stmt_bind_param($verifica, "s", $email);
mysqli_stmt_execute($verifica);
mysqli_stmt_store_result($verifica);

if (mysqli_stmt_num_rows($verifica) > 0) {
    mysqli_stmt_close($verifica);
    mysqli_close($conexao);
    if ($cadastroFeitoPorAdministrador) {
        retornarListaAposCadastroAdmin(
            'erro',
            'Esse e-mail já está cadastrado.',
            $paginaAnterior
        );
    }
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
    if ($cadastroFeitoPorAdministrador) {
        retornarListaAposCadastroAdmin(
            'erro',
            'Não foi possível preparar o cadastro.',
            $paginaAnterior
        );
    }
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
    $id = mysqli_insert_id($conexao);
    mysqli_stmt_close($stmt);
    mysqli_close($conexao);

    if ($cadastroFeitoPorAdministrador) {
        retornarListaAposCadastroAdmin(
            'sucesso',
            'Usuário cadastrado com sucesso!',
            $paginaAnterior
        );
    }

    session_regenerate_id(true);
    $_SESSION['aluno_id'] = $id;
    $_SESSION['aluno_nome'] = $nome;
    $_SESSION['aluno_email'] = $email;

    header("Location: ../index.html");
    exit();
}

if (mysqli_stmt_errno($stmt) === 1062) {
    mysqli_stmt_close($stmt);
    mysqli_close($conexao);
    if ($cadastroFeitoPorAdministrador) {
        retornarListaAposCadastroAdmin(
            'erro',
            'Esse e-mail já está cadastrado.',
            $paginaAnterior
        );
    }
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

if ($cadastroFeitoPorAdministrador) {
    retornarListaAposCadastroAdmin(
        'erro',
        'Não foi possível concluir o cadastro.',
        $paginaAnterior
    );
}

header("Location: ../html/cadastro.html?erro=cadastro");
exit();
