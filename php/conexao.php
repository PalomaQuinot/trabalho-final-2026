<?php
//Conectar no banco
$databaseHost = 'localhost';
$databaseUsuario = 'root';
$databaseSenha = '';
$databaseNome = 'aluno';

$conexao = mysqli_connect($databaseHost, $databaseUsuario, $databaseSenha, $databaseNome);
if (mysqli_connect_errno()) {
echo "Problemas para conectar no banco";
die();
}
// echo "Connected successfully";


?>

