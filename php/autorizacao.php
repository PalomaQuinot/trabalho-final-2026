<?php
const EMAIL_ADMIN_CADASTROS = 'palomaquinot.va024@academico.ifsul.edu.br';

function usuarioEhAdministrador(): bool
{
    $email = $_SESSION['aluno_email'] ?? null;

    return isset($_SESSION['aluno_id']) &&
        is_string($email) &&
        hash_equals(EMAIL_ADMIN_CADASTROS, strtolower(trim($email)));
}

function exigirAdministrador(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (!usuarioEhAdministrador()) {
        http_response_code(403);
        exit('Acesso negado.');
    }
}
