<?php

require_once "ProdutoDAO.php";

$nome = $_POST['nome'];
$preco = $_POST['preco'];
$quantidade = $_POST['quantidade'];

if(
    empty(trim($nome)) ||
    !is_numeric($preco) ||
    $preco < 0 ||
    !is_numeric($quantidade) ||
    $quantidade < 0
){
    exit("Dados inválidos");
}


// Cria um objeto do ProdutoDAO

$produtoDAO = new ProdutoDAO();

// Chamar o método cadastrar para fazer Insert
$produtoDAO->cadastrar($nome, $preco, $quantidade);

header("Location: cadastrar.php");
exit;
?>