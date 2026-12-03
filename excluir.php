<?php
require_once "ProdutoDAO.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    exit("Formulário não enviado!");
}

$id = $_POST["id"] ?? null;

if (empty($id)) {
    exit("Campo id deve ser preenchido");
}

$produtoDAO = new ProdutoDAO();

$produtoDAO->excluirPorId($id);

header("Location: index.php");
exit();


?>
