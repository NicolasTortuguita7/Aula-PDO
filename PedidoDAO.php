<?php
require_once "Conexao.php";

class PedidoDAO{
    // Cria um atributo private para a conexão
    private $conexao;

    // No Método construtor fazemos a conexão com o banco de dados
    public function __construct(){
        $banco = new Conexao();
        $this->conexao = $banco->conectar();
    }
    // Método de cadastro no banco de dados
    public function cadastrar($idProduto, $quantidade){
        // Cria o comando insert no banco
        $sqlInsert = "INSERT INTO pedidos (produto_id, quantidade)
            VALUES (:idProduto,:quantidade)";

            // Prepara a execução do comando SQL 
            $comandoInsert = $this->conexao->prepare($sqlInsert);

            // Executar o comando passando os valores
            $comandoInsert->execute([
                "idProduto" => $idProduto,
                "quantidade" => $quantidade
            ]);
    }
}




?>