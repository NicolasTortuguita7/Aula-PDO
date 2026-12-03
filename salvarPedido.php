<?php

require_once "PedidoDAO.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    exit("Formulário não enviado!");
}

$produtoID = $_POST["produto_id"] ?? null;
$quantidade = $_POST["quantidade"] ?? null;

if (
    empty($produtoID) ||
    !is_numeric($quantidade) ||
    $quantidade <= 0
) {
    exit("Dados inválidos!");
}

$pedidoDAO = new PedidoDAO();

$pedidoDAO->cadastrar($produtoID, $quantidade);

header("Location: cadastrarPedido.php");
exit;
