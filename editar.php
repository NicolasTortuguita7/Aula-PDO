<?php
require_once "ProdutoDAO.php";

$idEnviado = $_GET["id"];


$produtoDAO = new ProdutoDAO();
$informacoes = $produtoDAO->buscarPOrId($idEnviado);

if(!$informacoes){
    exit("produto não encontrado !");
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar: <?= $informacoes["nome"]?></title>
</head>
<body>
    <h1>Editar produtos</h1>
    <form action="atualizar.php" method="post">
        <label for="">Nome</label>
        <br>
        <input type="text" name="nome" value="<?= $informacoes["nome"]?>" required>
        <br>
        <label for="">Preço</label>
        <br>
        <input type="text" name="preco" value="<?= $informacoes["preco"]?>" required>
        <br>
        <label for="">quantidade</label>
        <br>
        <input type="text" name="quantidade" value="<?= $informacoes["quantidade"]?>" required>
        <br>
        <input type="hidden" name="id" value="<?= $informacoes["id"]?>">
        <br>
        <button type="submit">Atualizar </button>
    </form>
</body>
</html>