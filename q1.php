<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Questão 01</title>
    
</head>
<body>
    <h2>Dados do Cliente</h2>

    <?php

$nomecompleto = $_POST["nomecompleto"];
$nomeusuario = $_POST["nomesocial"];
$cidade = $_POST["cidade"];
$email = $_POST["email"];
$profissao = $_POST["profissão"];

/* uai wuelito, tive que pesquisar pra entender que a tabela só funciona se for um echo/print pra cada abertura de <> */

        echo "<table border='1' style='text-align: center;'";

        echo "
        <tr>
        <th>Campo</th>
        <th>Informação</th>
        </tr>";

        echo "
        <tr>
        <td>Nome</td>
        <td>$nomecompleto</td>
        </tr>";

        echo "
        <tr>
        <td>Usuário</td>
        <td>$nomeusuario</td>
        </tr>";

        echo "
        <tr>
        <td>Cidade</td>
        <td>$cidade</td>
        </tr>";

        echo "
        <tr>
        <td>Email</td>
        <td>$email</td>
        </tr>";

        echo "
        <tr>
        <td>Profissão</td>
        <td>$profissao</td>
        </tr>";

        echo "</table>";

    ?>

</body>
</html>
