
<?php

require_once "UsuarioDAO.php";

session_start();

$email = $_POST["email"];
$senha = $_POST["senha"];

if (!$email || !$senha) {
    exit("Email e senha são obrigatórios!");
}

$usuarioDAO = new UsuarioDAO();
$usuario = $usuarioDAO->buscarPorEmail($email);

if ($usuario && $senha == $usuario["senha"]) {

    $_SESSION["id"] = $usuario["id"];
    $_SESSION["nome"] = $usuario["nome"];

    header("Location: index.php");
    exit;

} else {
    exit("E-mail ou senha inválidos!");
}



?>
