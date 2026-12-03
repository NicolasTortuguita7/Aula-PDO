<?php
require_once "Conexao.php";

class UsuarioDAO{
    private $conexao;

    public function __construct(){
        $banco = new Conexao();
        $this->conexao = $banco->conectar();
    }
    public function buscarPOrEmail($email){
        $sql = "SELECT * FROM usuarios WHERE  email = :email";

        $comandoId = $this->conexao->prepare($sql);

        $comandoId->execute(["email" => $email]);


        return $comandoId->Fetch();
    }
}


?>