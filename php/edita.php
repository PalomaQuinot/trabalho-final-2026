<?php
/* ==============================================================================
BLOCO 1: LIGAÇÃO À BASE DE DADOS E CONSULTA DOS DADOS DO ALUNO
============================================================================== */

// 1. Inclui o ficheiro de ligação à base de dados.
// O 'require_once' garante que o ficheiro é carregado apenas uma vez e interrompe
// o script caso o ficheiro de ligação não seja encontrado.
require_once (__DIR__ . "/conexao.php");

// 2. Inicialização preventiva da variável $dadosAluno.
// Criamos um array com estruturas vazias para evitar erros do tipo "Undefined index"
// no HTML, caso a página seja acedida diretamente sem passar um ID na URL.
$dadosAluno = [
'pk_codigo_aluno' => '',
'nome' => '',
'sobrenome' => '',
'idade' => ''
];

// 3. Validação do parâmetro recebido via URL (método GET).
// 'isset()' verifica se a chave existe na URL e '!empty()' garante que tem algum valor.
if (isset($_GET['pk_codigo_aluno']) && !empty($_GET['pk_codigo_aluno'])) {

// Armazena o ID do aluno recebido pela URL
$COD_ALUNO = $_GET['pk_codigo_aluno'];

/* --------------------------------------------------------------------------
CONCEITO DE SEGURANÇA: PREPARED STATEMENTS (Consultas Preparadas)
Nunca concatenamos variáveis diretamente na instrução SQL para evitar
ataques de SQL Injection. Usamos o ponto de interrogação (?) como um
marcador de posição seguro (placeholder).
-------------------------------------------------------------------------- */
$sql = "SELECT * FROM aluno WHERE pk_codigo_aluno = ?";

// Prepara a consulta na base de dados
// Statement é o termo técnico padrão para representar
// uma consulta SQL que foi preparada e enviada ao
// servidor.
$stmt = mysqli_prepare($conexao, $sql);

if ($stmt) {
// Vincula a variável ao marcador '?'.
// O caractere "i" especifica que o valor esperado é do tipo Inteiro (Integer).
mysqli_stmt_bind_param($stmt, "i", $COD_ALUNO);

// Executa a instrução preparada
mysqli_stmt_execute($stmt);

// Obtém o conjunto de resultados vindo da base de dados
$resultado = mysqli_stmt_get_result($stmt);

// 'mysqli_fetch_array' converte a linha da tabela num array associativo
if ($linha = mysqli_fetch_array($resultado)) {
$dadosAluno = $linha; // Guarda os dados reais do aluno para preencher o formulário
}

// Liberta a memória associada à instrução preparada
mysqli_stmt_close($stmt);
}
}

// Encerra a ligação com a base de dados após concluir as operações
mysqli_close($conexao);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Editar Aluno</title>
<link rel="stylesheet" type="text/css" href="../css/style.css">
<style>
    body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #fff0f5; /* Fundo rosa bem claro */
    color: #4a4a4a;
    margin: 0;
    padding: 40px 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    box-sizing: border-box;
}

/* Card Principal */
body > div {
    background-color: #ffffff;
    padding: 35px 40px;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(233, 30, 99, 0.08);
    border: 2px solid #f8bbd0;
    max-width: 450px;
    width: 100%;
}

/* Esconde a tag legend caso exista */
legend {
    display: none;
}

/* Título */
h2 {
    color: #d81b60;
    text-align: center;
    font-size: 1.6rem;
    font-weight: 700;
    margin-top: 0;
    margin-bottom: 25px;
}

/* Rótulos dos Campos (Labels) */
label {
    display: block;
    color: #d81b60;
    font-weight: 600;
    font-size: 0.95rem;
    margin-bottom: 6px;
    text-align: left;
}

/* Inputs de Texto e Número */
input[type="text"],
input[type="number"] {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #f8bbd0;
    background-color: #fff5f8;
    border-radius: 12px;
    font-size: 0.95rem;
    color: #4a4a4a;
    box-sizing: border-box;
    outline: none;
    transition: all 0.2s ease;
}

input[type="text"]:focus,
input[type="number"]:focus {
    border-color: #e91e63;
    background-color: #ffffff;
    box-shadow: 0 0 5px rgba(233, 30, 99, 0.2);
}

/* Remover quebras <br> extras do formulário para manter o espaçamento uniforme */
form br {
    display: none;
}

/* Margem entre os campos */
input[type="text"],
input[type="number"] {
    margin-bottom: 20px;
}

/* Estilização dos Botões */
input[type="submit"],
input[type="reset"],
input[type="button"] {
    width: 100%;
    padding: 12px;
    font-size: 0.95rem;
    font-weight: bold;
    border-radius: 25px;
    cursor: pointer;
    transition: all 0.2s ease;
    margin-bottom: 12px;
    box-sizing: border-box;
}

/* Botão Salvar Alterações (Ação Principal) */
form input[type="submit"] {
    background-color: #f0f0f0;
    color: #000000;
    border: 1px solid #e0e0e0;
}

form input[type="submit"]:hover {
    background-color: #e4e4e4;
}

/* Botão Limpar */
input[type="reset"] {
    background-color: #f48fb1;
    color: #ffffff;
    border: none;
}

input[type="reset"]:hover {
    background-color: #f06292;
}

/* Botão Lista de Alunos */
input[type="button"],
body > div > form:first-child input[type="submit"] {
    background-color: #ffffff;
    color: #c2185b;
    border: 2px solid #f8bbd0;
}

input[type="button"]:hover,
body > div > form:first-child input[type="submit"]:hover {
    background-color: #fff0f5;
    border-color: #f06292;
}

/* Mensagens de Feedback */
div p {
    font-size: 0.95rem;
    font-weight: 600;
    padding: 10px 14px;
    border-radius: 10px;
    text-align: center;
    margin-bottom: 20px;
}

/* Sucesso */
p[style*="color: green"] {
    color: #2e7d32 !important;
    background-color: #e8f5e9;
    border: 1px solid #c8e6c9;
}

/* Erro */
p[style*="color: red"] {
    color: #c62828 !important;
    background-color: #ffebee;
    border: 1px solid #ffcdd2;
}
</style>
</head>
<body>
<div>
<!-- Formulário secundário apenas para navegação de regresso à lista -->
<!-- <form action="lista.php" method="POST">
<input id="inputb" class="large" type="submit" name="exibe" value="Listar Alunos" tabindex="10">
</form>
<br> -->

<!-- Formulário principal de edição: envia os dados alterados para 'edita_ok.php' via POST -->
<form name="cadastro" action="edita_ok.php" method="POST">
<legend id="legend_cadastro">Dados Pessoais</legend>
<h2>Formulário de Edição de Aluno</h2>

<!--
CONCEITO CHAVE: Campo Oculto (type="hidden")
Este campo não fica visível para o utilizador na ecrã, mas é indispensável.
Ele transporta a Chave Primária (pk_codigo_aluno) para o ficheiro 'edita_ok.php'
saber exatamente QUAL registo deve atualizar na instrução UPDATE do SQL.
-->
<input type="hidden" name="pk_codigo_aluno" value="<?php echo $dadosAluno['pk_codigo_aluno']; ?>">

<!-- Campo Nome: O atributo 'value' injeta o valor atual vindo da base de dados -->
<label for="nome">Nome:</label>
<input type="text" class="large" value="<?php echo $dadosAluno['nome']; ?>" maxlength="25" name="nome" placeholder="nome" autocomplete="on" autofocus tabindex="1" required/>
<br><br>

<!-- Campo Sobrenome -->
<label for="sobrenome">Sobrenome:</label>
<input type="text" id="sobrenome" name="sobrenome" value="<?php echo $dadosAluno['sobrenome']; ?>" maxlength="20" required>
<br><br>

<!-- Campo Idade -->
<label for="idade">Idade:</label>
<input type="number" id="idade" name="idade" value="<?php echo $dadosAluno['idade']; ?>" min="1" required>
<br><br>

<!-- Botão de submissão dos dados atualizados -->
<input type="submit" value="Salvar Alterações">

<!-- Botão de redefinição dos campos do formulário -->
<input type="reset" value="Limpar">

<!--
DICA DE BOAS PRÁTICAS: type="button"
Utiliza-se 'type="button"' em vez de 'type="submit"' em botões de navegação simples.
Isso impede que o formulário submeta dados acidentalmente quando o utilizador apenas
quer mudar de página.
-->
<input type="submit" value="Lista de Alunos" onclick="window.location.href='lista.php'">
</form>
</div>
</body>
</html>