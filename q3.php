<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questão 03</title>
</head>

<body>

<?php
$nomecliente = $_POST['nomecliente'];
$saborpizza = $_POST['saborpizza'];
$endereco = $_POST['endereco'];
$bairro = $_POST['bairro'];
$referencia = $_POST['referencia'];

echo "<h1>PEDIDO ENVIADO COM SUCESSO!</h1>";
echo "<br>";
echo "<p>Cliente: $nomecliente</p>";
echo "<p>Pizza Escolhida: $saborpizza</p>";
echo "<p>Endereço: $endereco</p>";
echo "<p>Bairro: $bairro</p>";
echo "<p>Referência: $referencia</p>";
?>

</body>
</html>