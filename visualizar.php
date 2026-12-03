<?php
require_once "ProdutoDAO.php";

$IDinformado = $_GET["id"];

$produtoDAO = new ProdutoDAO();
$informacoes = $produtoDAO->buscarPOrId($IDinformado);


if(!$informacoes){
    exit("produto não encontrado !");
}


?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produto: <?= $informacoes["nome"]?></title>
</head>
<body>
    <p><b>ID:</b><?= $informacoes["id"]?></p>
    <p><b>Nome::</b><?= $informacoes["nome"]?></p>
    <p><b>Preço:</b><?= $informacoes["preco"]?></p>
    <p><b>Quantidade:</b><?= $informacoes["quantidade"]?></p>
    <a href="index.php">Voltar para a Listagem de Produtos </a>
</body>
</html>