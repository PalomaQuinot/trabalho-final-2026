<?php
/*
* Inclui o arquivo responsável pela conexão
* com o banco de dados.
*/
require_once(__DIR__ . "/conexao.php");
/*
* Comando SQL que seleciona todos os registros
* da tabela aluno.
*/
$sql = "SELECT * FROM aluno";

/*
* Executa a consulta SQL.
* O primeiro parâmetro é a conexão com o banco.
* O segundo parâmetro é o comando SQL.
*/
$resultado = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="../css/style.css">
        <style>
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: #f5f5f5;
            color: #111111;
            margin: 0;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            box-sizing: border-box;
        }

        /* Card Principal (div1) */
        .div1 {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 4px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e0e0e0;
            max-width: 900px;
            width: 100%;
        }

        /* Título */
        h1 {
            color: #111111;
            text-align: center;
            margin-top: 0;
            margin-bottom: 30px;
            font-size: 1.75rem;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        /* Estilização da Tabela */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            border: 1px solid #e0e0e0;
        }

        /* Cabeçalho da Tabela */
        th {
            background-color: #111111;
            color: #ffffff;
            padding: 14px 16px;
            text-align: left;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Linhas e Células */
        td {
            padding: 14px 16px;
            border-bottom: 1px solid #e5e5e5;
            font-size: 0.95rem;
            color: #222222;
        }

        /* Efeito Zebrado Sutil */
        tr:nth-child(even) {
            background-color: #fafafa;
        }

        /* Efeito ao Passar o Mouse na Linha */
        tr:hover {
            background-color: #f0f0f0;
            transition: background-color 0.2s ease;
        }

        /* Links de Ação (Editar e Deletar) */
        td a {
            text-decoration: none;
            font-weight: 600;
            padding: 7px 14px;
            border-radius: 6px;
            font-size: 0.85rem;
            display: inline-block;
            margin-right: 0px;
            margin-left: 15px;
            transition: all 0.2s ease;
        }

        /* Botão Editar (Estilo botão "Cadastre-se") */
        td a[href*='edita.php'] {
            background-color: #ffffff;
            color: #111111;
            border: 1px solid #111111;
        }

        td a[href*='edita.php']:hover {
            background-color: #111111;
            color: #ffffff;
        }

        /* Botão Deletar (Estilo botão "Limpar") */
        td a[href*='deleta_ok.php'] {
            background-color: #d9d9d9;
            color: #111111;
            border: 1px solid #d9d9d9;
        }

        td a[href*='deleta_ok.php']:hover {
            background-color: #c2c2c2;
            border-color: #c2c2c2;
        }

        /* Formulário e Botão de Cadastro (Estilo botão "Fazer login") */
        form {
            display: flex;
            justify-content: center;
        }

        #inputb {
            background-color: #000000;
            color: #ffffff;
            border: none;
            padding: 14px 28px;
            font-size: 0.95rem;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            max-width: 300px;
            transition: background-color 0.2s ease;
        }

        #inputb:hover {
            background-color: #333333;
        }
        th:last-child, td:last-child {
    width: 1%;
    white-space: nowrap;
    text-align: center;
}

    </style>

</head>

<body>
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
                echo "<td>" . $dados['pk_codigo_aluno'] . "</td>";
                echo "<td>" . $dados['nome'] . "</td>";
                echo "<td>" . $dados['sobrenome'] . "</td>";
                echo "<td>" . $dados['idade'] . "</td>";
                echo "<td>" . $dados['email'] . "</td>";
                echo "<td> <a href='edita.php?pk_codigo_aluno={$dados['pk_codigo_aluno']}'>Editar</a> ";
                echo "<a href='deleta_ok.php?pk_codigo_aluno={$dados['pk_codigo_aluno']}'>Deletar</a> </td>";
                echo "</tr>";
            } //fim WHILE
            mysqli_close($conexao);
            ?>
        </table> <!-- fim tabela -->
        <br>
        <!-- form chama o cadastro -->
        <form action="../html/cadastro.html" method="POST">
            <input id="inputb" class="medium" type="submit" name="exibe" value="Cadastrar Aluno" tabindex="10" />
        </form>
    </div>
</body>

</html>