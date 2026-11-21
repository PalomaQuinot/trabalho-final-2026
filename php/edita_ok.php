<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Editar Aluno</title>
<link href="../css/style.css" rel="stylesheet">
<style>
    /* Configuração Geral da Página */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #fff0f5; /* Fundo rosa claro */
    color: #4a4a4a;
    margin: 0;
    padding: 40px 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    box-sizing: border-box;
}

/* Card Principal (Envolve o conteúdo da página) */
body > div,
.card-confirmacao {
    background-color: #ffffff;
    padding: 35px 40px;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(233, 30, 99, 0.08);
    border: 2px solid #f8bbd0;
    max-width: 420px;
    width: 100%;
    text-align: center;
    box-sizing: border-box;
}

/* Título (Aluno Editado / Aluno Deletado) */
h1 {
    color: #d81b60;
    font-size: 1.6rem;
    font-weight: 700;
    margin-top: 0;
    margin-bottom: 20px;
}

/* Mensagem de Sucesso (Registro atualizado com sucesso!) */
p, .p {
    font-size: 1rem;
    font-weight: 600;
    color: #2e7d32; /* Verde para indicação de sucesso */
    background-color: #e8f5e9;
    padding: 12px 16px;
    border-radius: 10px;
    border: 1px solid #c8e6c9;
    margin-top: 0;
    margin-bottom: 25px;
}

/* Formulário e Botão "Listar Alunos" */
form {
    margin: 0;
    padding: 0;
}

input[type="submit"],
#inputb {
    background-color: #e91e63;
    color: #ffffff;
    border: none;
    padding: 12px 24px;
    font-size: 0.95rem;
    font-weight: bold;
    border-radius: 25px;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(233, 30, 99, 0.3);
    transition: all 0.3s ease;
    width: 100%;
    box-sizing: border-box;
}

input[type="submit"]:hover,
#inputb:hover {
    background-color: #d81b60;
    box-shadow: 0 6px 15px rgba(233, 30, 99, 0.4);
    transform: translateY(-2px);
}
</style>

<!-- JavaScript responsável pelo redirecionamento automático após 5 segundos -->
<script>
function cadastrosuccessfuly(){
setTimeout(() => { window.location.href = 'lista.php'; }, 5000);
}
function cadastrofailed(){
setTimeout(() => { window.location.href = 'lista.php'; }, 5000);
}
</script>
</head>
<body>
<div>
<h1>Aluno Editado</h1>
<?php
/* Conectar no banco de dados */
require_once (__DIR__."/conexao.php");

/* ==============================================================================
1. VALIDAÇÃO DOS CAMPOS RECEBIDOS VIA POST
Verifica se os 4 campos do formulário (pk_codigo_aluno, nome, sobrenome, idade)
existem e se nenhum deles foi enviado em branco.
============================================================================== */
if (
isset($_POST['pk_codigo_aluno'], $_POST['nome'], $_POST['sobrenome'], $_POST['idade']) &&
!empty($_POST['pk_codigo_aluno']) && !empty($_POST['nome']) &&
!empty($_POST['sobrenome']) && !empty($_POST['idade'])
) {
// Atribuição dos valores enviados pelo formulário em variáveis locais
$COD_ALUNO = $_POST['pk_codigo_aluno'];
$NOME = $_POST['nome'];
$SOBRENOME = $_POST['sobrenome'];
$IDADE = $_POST['idade'];

/* ==============================================================================
2. CONSULTA PREPARADA (UPDATE com Prepared Statement)
Usamos marcadores de posição (?) nos campos que vão ser alterados e no WHERE.
Isso previne contra ataques de SQL Injection.
============================================================================== */
$sql = "UPDATE aluno
SET
nome = ?,
sobrenome = ?,
idade = ?
WHERE pk_codigo_aluno = ?";

// Prepara a consulta SQL na conexão ativa
$stmt = mysqli_prepare($conexao, $sql);

if ($stmt) {
/*
3. ASSOCIAÇÃO DE PARÂMETROS (bind_param)
"ssii" define os tipos dos dados em ordem:
's' = string (nome)
's' = string (sobrenome)
'i' = integer (idade)
'i' = integer (pk_codigo_aluno)
*/
mysqli_stmt_bind_param($stmt, "ssii", $NOME, $SOBRENOME, $IDADE, $COD_ALUNO);

// Executa a atualização no banco de dados
$retornoUpdate = mysqli_stmt_execute($stmt);

if ($retornoUpdate) {
echo "<p class='p'>Registro atualizado com sucesso!</p><br>";
echo "<script>cadastrosuccessfuly();</script>";
} else {
echo "<p class='p'>Erro ao atualizar registro!</p><br>";
echo "<script>cadastrofailed();</script>";
}

// Liberta a memória da instrução preparada
mysqli_stmt_close($stmt);
} else {
echo "<p class='p'>Erro ao preparar a consulta no banco de dados!</p><br>";
echo "<script>cadastrofailed();</script>";
}

// Encerra a conexão com o banco de dados
mysqli_close($conexao);

} else {
// Mensagem exibida caso algum dos campos não tenha sido preenchido
echo "<p class='p'>Opss! Tente novamente! Mas agora preenchendo todos os campos!</p><br>";
}
?>
<br>
<form action="lista.php" method="POST">
<input id="inputb" class="large" type="submit" name="exibe" value="Listar Alunos" tabindex="10"/>
</form>
</div>
</body>
</html>