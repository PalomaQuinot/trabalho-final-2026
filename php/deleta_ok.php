<!DOCTYPE html>
<html lang="pt-br">

<head>
    <title>Deletar Aluno</title>
    <link href="../css/style.css" rel="stylesheet">
</head>
<script>
    // Functions JScript com sintaxe atualizada
    function cadastrosuccessfuly() {
        setTimeout(function() {
            window.location = 'lista.php';
        }, 1500);
    }

    function cadastrofailed() {
        setTimeout(function() {
            window.location = 'lista.php';
        }, 1500);
    }
</script>

<body>
    <h1>Aluno Deletado</h1>
    <?php
    /* Conectar no banco */
    require_once(__DIR__ . "/conexao.php");

    // Verifica se a chave pk_codigo_aluno veio via GET
    if (isset($_GET['pk_codigo_aluno']) && !empty($_GET['pk_codigo_aluno'])) { 
        
        // Garante que o valor seja tratado como número inteiro (proteção básica contra SQL Injection)
        $COD_ALUNO = (int)$_GET['pk_codigo_aluno']; 

        $sql = "DELETE FROM aluno WHERE pk_codigo_aluno = $COD_ALUNO;";
        $retornoDelete = mysqli_query($conexao, $sql);

        if ($retornoDelete) {
            echo "<p class='p'>Registro deletado com sucesso!</p></br>";
            // echo "<script>cadastrosuccessfuly();</script>";
        } else {
            echo "<p class='p'>Registro não foi deletado!</p></br>";
            // echo "<script>cadastrofailed();</script>";
        }
        
        mysqli_close($conexao);
    }
    ?>
    <br>
    <form action="lista.php" method="POST">
        <input id="inputb" class="large" type="submit" name="exibe" value="Listar Alunos" tabindex="10" />
    </form>

</body>

</html>