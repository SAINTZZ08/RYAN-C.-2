<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questão 02</title>
</head>

<body>

<?php
$nomeproduto = $_GET["nomeproduto"];
$marca = $_GET["marca"];
$Categoria = $_GET["Categoria"];

echo "<h1>Pesquisa realizada com sucesso!</h1>" ;

echo "<p>Produto pesquisado: $nomeproduto</p>";

echo "<p>Marca: $marca </p>";

echo "<p>Categoria: $Categoria</p>";

?>

</body>
</html>