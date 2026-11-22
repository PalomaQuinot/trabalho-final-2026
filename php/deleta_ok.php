<?php
require_once(__DIR__ . "/autorizacao.php");
exigirAdministrador();
require_once(__DIR__ . "/conexao.php");

$idAluno = filter_var($_GET['pk_codigo_aluno'] ?? null, FILTER_VALIDATE_INT);
$idAdministrador = (int)$_SESSION['aluno_id'];
$mensagem = 'Cadastro não encontrado ou não foi possível excluí-lo.';
$sucesso = false;

if ($idAluno !== false && $idAluno > 0) {
    if ($idAluno === $idAdministrador) {
        $mensagem = 'A conta administradora não pode ser excluída.';
    } else {
        $stmt = mysqli_prepare(
            $conexao,
            "DELETE FROM aluno WHERE pk_codigo_aluno = ? AND pk_codigo_aluno <> ?"
        );

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ii", $idAluno, $idAdministrador);
            $executado = mysqli_stmt_execute($stmt);
            $sucesso = $executado && mysqli_stmt_affected_rows($stmt) > 0;
            if ($sucesso) {
                $mensagem = 'Cadastro excluído com sucesso.';
            }
            mysqli_stmt_close($stmt);
        } else {
            $mensagem = 'Não foi possível preparar a exclusão do cadastro.';
        }
    }
}

mysqli_close($conexao);
$_SESSION['admin_flash'] = [
    'tipo' => $sucesso ? 'sucesso' : 'erro',
    'mensagem' => $mensagem
];

$urlLista = 'lista.php';
$paginaAnterior = $_GET['paginaAnterior'] ?? null;
if (is_string($paginaAnterior) && trim($paginaAnterior) !== '') {
    $urlLista .= '?paginaAnterior=' . rawurlencode(trim($paginaAnterior));
}

header("Location: " . $urlLista);
exit();
