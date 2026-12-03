<?php
require_once "ProdutoDAO.php";

$id = $_POST["id"];
$nome = $_POST["nome"];
$quantidade = $_POST["quantidade"];
$preco = $_POST["preco"];

$produtoDAO = new ProdutoDAO();

$produtoDAO->AtualizarProduto($id, $nome, $preco, $quantidade);

header("Location: index.php");
exit;

?>