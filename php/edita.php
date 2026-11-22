<?php
require_once(__DIR__ . "/autorizacao.php");
exigirAdministrador();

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
'idade' => '',
'email' => ''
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
$sql = "SELECT pk_codigo_aluno, nome, sobrenome, idade, email
        FROM aluno
        WHERE pk_codigo_aluno = ?";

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
$ehContaAdministradora = $dadosAluno['pk_codigo_aluno'] !== '' &&
    (int)$dadosAluno['pk_codigo_aluno'] === (int)($_SESSION['aluno_id'] ?? 0);
mysqli_close($conexao);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Editar Usuário</title>
<link rel="stylesheet" type="text/css" href="../css/style-admin.css?v=10">
</head>
<body class="admin-edita">
<div class="card-edicao">
<!-- Formulário secundário apenas para navegação de regresso à lista -->
<!-- <form action="lista.php" method="POST">
<input id="inputb" class="large" type="submit" name="exibe" value="Listar Alunos" tabindex="10">
</form>
<br> -->

<!-- Formulário principal de edição: envia os dados alterados para 'edita_ok.php' via POST -->
<form name="cadastro" action="edita_ok.php" method="POST">
<legend id="legend_cadastro">Dados Pessoais</legend>
<h2>Formulário de Edição de Usuário</h2>

<!--
CONCEITO CHAVE: Campo Oculto (type="hidden")
Este campo não fica visível para o utilizador na ecrã, mas é indispensável.
Ele transporta a Chave Primária (pk_codigo_aluno) para o ficheiro 'edita_ok.php'
saber exatamente QUAL registo deve atualizar na instrução UPDATE do SQL.
-->
<input type="hidden" name="pk_codigo_aluno" value="<?php echo $dadosAluno['pk_codigo_aluno']; ?>">

<!-- Campo Nome: O atributo 'value' injeta o valor atual vindo da base de dados -->
<label for="nome">Nome:</label>
<input type="text" class="large" value="<?php echo htmlspecialchars((string)$dadosAluno['nome'], ENT_QUOTES, 'UTF-8'); ?>" maxlength="25" name="nome" placeholder="nome" autocomplete="on" autofocus tabindex="1" required/>
<br><br>

<!-- Campo Sobrenome -->
<label for="sobrenome">Sobrenome:</label>
<input type="text" id="sobrenome" name="sobrenome" value="<?php echo htmlspecialchars((string)$dadosAluno['sobrenome'], ENT_QUOTES, 'UTF-8'); ?>" maxlength="20" required>
<br><br>

<!-- Campo Idade -->
<label for="idade">Idade:</label>
<input type="number" id="idade" name="idade" value="<?php echo $dadosAluno['idade']; ?>" min="1" required>
<br><br>

<!-- Campo E-mail -->
<label for="email">E-mail:</label>
<input type="email" id="email" name="email" value="<?php echo htmlspecialchars((string)$dadosAluno['email'], ENT_QUOTES, 'UTF-8'); ?>" maxlength="254" autocomplete="email" required <?php echo $ehContaAdministradora ? 'readonly aria-describedby="aviso-email-admin"' : ''; ?>>
<?php if ($ehContaAdministradora): ?>
<small id="aviso-email-admin" class="campo-protegido">O e-mail da conta administradora não pode ser alterado.</small>
<?php endif; ?>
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
<input type="button" value="Lista de Usuários" onclick="window.location.href='lista.php'">
</form>
</div>
<script src="../js/fundo-admin.js?v=8"></script>
</body>
</html>