<?php

class Conexao {
    // IP do banco de dados
    private string $servidor = "localhost";
    // Nome DataBase
    private string $banco = "aula_pdo";
    // Usuário para fazer login no banco
    private string $usuario = "root";
    // Senha para fazer login no banco 
    private string $senha = "";

    // Método de conexão 
    public function conectar() {
        // Configuração padrão do MySQL / MariaDB
        $dns = "mysql:host=$this->servidor;dbname=$this->banco;charset=utf8mb4;";

        // criando o objeto da classe PDO
        $conexao = new PDO($dns, $this->usuario, $this->senha, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        // Retornar o Objeto da Conexão
        return $conexao;
    }
} 

?>