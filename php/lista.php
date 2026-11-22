<?php
require_once(__DIR__ . "/autorizacao.php");
exigirAdministrador();

/*
* Inclui o arquivo responsável pela conexão
* com o banco de dados.
*/
require_once(__DIR__ . "/conexao.php");
/*
* Comando SQL que seleciona todos os registros
* da tabela aluno.
*/
$sql = "SELECT pk_codigo_aluno, nome, sobrenome, idade, email FROM aluno";

/*
* Executa a consulta SQL.
* O primeiro parâmetro é a conexão com o banco.
* O segundo parâmetro é o comando SQL.
*/
$resultado = mysqli_query($conexao, $sql);

if (!$resultado) {
    mysqli_close($conexao);
    http_response_code(500);
    exit("Não foi possível carregar a lista de cadastros.");
}

$notificacao = $_SESSION['admin_flash'] ?? null;
unset($_SESSION['admin_flash']);
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="../css/style-admin.css?v=9">

</head>

<body class="admin-lista">
    <?php if (is_array($notificacao) && isset($notificacao['tipo'], $notificacao['mensagem'])):
        $tipoNotificacao = $notificacao['tipo'] === 'sucesso' ? 'sucesso' : 'erro';
        $papelNotificacao = $tipoNotificacao === 'sucesso' ? 'status' : 'alert';
    ?>
        <div class="admin-notificacao admin-notificacao--<?php echo $tipoNotificacao; ?>" role="<?php echo $papelNotificacao; ?>" aria-live="polite">
            <span><?php echo htmlspecialchars((string)$notificacao['mensagem'], ENT_QUOTES, 'UTF-8'); ?></span>
            <button type="button" aria-label="Fechar mensagem" onclick="this.parentElement.remove()">&times;</button>
        </div>
    <?php endif; ?>
    <div class="div1"> <!-- div principal -->
        <h1>Lista de Cadastros</h1>
        <table> <!-- tabela -->
            <tr> <!-- linha -->
                <th>Código</th> <!-- colunas -->
                <th>Nome</th>
                <th>Sobrenome</th>
                <th>Idade</th>
                <th>E-mail</th>
                <th>Ações</th> <!-- Adicione esta coluna -->
            </tr>
            <?php
            //include "conexao.php";
            //o WHILE percorre todas colunas do array $dados que recebe todas a linhas do resultado da pesquisa $resultado
            while ($dados = mysqli_fetch_array($resultado)) {
                // mysqli_fetch_array fica retornando verdeiro
                // enquanto houver linhas no resultado da pesquisa,
                // quando não houver mais linhas ele retorna falso e sai do WHILE
                echo "<tr>";
                    $idAluno = (int)$dados['pk_codigo_aluno'];
                    echo "<td>" . $idAluno . "</td>";
                    echo "<td>" . htmlspecialchars((string)$dados['nome'], ENT_QUOTES, 'UTF-8') . "</td>";
                    echo "<td>" . htmlspecialchars((string)$dados['sobrenome'], ENT_QUOTES, 'UTF-8') . "</td>";
                    echo "<td>" . (int)$dados['idade'] . "</td>";
                    echo "<td>" . htmlspecialchars((string)$dados['email'], ENT_QUOTES, 'UTF-8') . "</td>";
                    echo "<td><a href='edita.php?pk_codigo_aluno={$idAluno}'>Editar</a> ";
                    if ($idAluno !== (int)($_SESSION['aluno_id'] ?? 0)) {
                        echo "<a href='deleta_ok.php?pk_codigo_aluno={$idAluno}'>Deletar</a>";
                    }
                    echo "</td>";
                echo "</tr>";
            } //fim WHILE
            mysqli_close($conexao);
            ?>
        </table> <!-- fim tabela -->
        <br>
        <!-- form chama o cadastro -->
        <form action="../html/cadastro.html" method="POST">
            <input id="inputb" class="medium" type="submit" name="exibe" value="Cadastrar Usuário" tabindex="10" />
        </form>
    </div>
    <script src="../js/fundo-admin.js?v=8"></script>
</body>

</html>