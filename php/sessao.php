<?php
session_start();
require_once(__DIR__ . "/autorizacao.php");

header('Content-Type: application/json; charset=utf-8');

$nome = $_SESSION['aluno_nome'] ?? null;

echo json_encode([
    'nome' => is_string($nome) && trim($nome) !== '' ? $nome : null,
    'administrador' => usuarioEhAdministrador()
], JSON_UNESCAPED_UNICODE);
