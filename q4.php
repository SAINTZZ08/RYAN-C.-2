<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questão 04</title>
</head>

<body>

<?php
$nomejogador = $_POST['nomejogador'];
$nickname = $_POST['nickname'];
$jogofav = $_POST['jogofav'];
$equipe = $_POST['equipe'];
$cidade = $_POST['cidade'];

echo "<h1>INSCRIÇÃO CONFIRMADA!</h1> ";
echo "<br>";
echo "<p>
Jogador: $nomejogador <br>
Nickname: $nickname <br>
Jogo Favorito: $jogofav <br>
Equipe: $equipe <br>
Cidade: $cidade
</p>";

?>

</body>
</html>