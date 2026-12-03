<?php 
require_once 'ProdutoDAO.php'; 
require_once 'verificaLogin.php';

// Crie um objeto da classe ProdutoDAO 
$produto = new ProdutoDAO(); 

$informacoesProdutos = $produto->listar(); 
// echo "<pre>";
// var_dump($informacoesProdutos);
// echo "</pre>" ;
?>

<body>
    <h1>Olá, <?= $_SESSION["nome"] ?></h1>
    <br>
    <hr>
    <form action="sair.php" method="post">
        <button type="submit">Sair</button>
    </form>
    <h1>Produtos Cadastrados</h1>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Preço</th>
                <th>Quantidade</th>
                <th>Visualizar</th>
                <th>Editar</th>
                <th>Excluir</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Ajustado para usar $produto (no singular) para cada item da lista
            foreach($informacoesProdutos as $produto){
            ?>
            <tr>
                <td><?= $produto['id']?></td>
                <td><?= $produto['nome']?></td>
                <td><?= $produto['preco']?></td>
                <td><?= $produto['quantidade']?></td>
                <!-- Visualizar -->
                 <td><a href="visualizar.php?id=<?= $produto["id"]?>">Visualizar</a></td>
                 <!-- Editar -->
                  <td><a href="editar.php?id=<?= $produto["id"]?>">Editar</a></td>
                  <td>
                    <!-- Excluir -->
                    <form action="excluir.php" method="post">
                        <input type="hidden" name="id" value="<?= $produto["id"] ?>">
                        <button type="submit">Excluir</button>
                    </form>
                  </td>
            </tr>
            <?php // Corrigido: faltava o '<?php' antes de fechar a chave
             }
            ?>
        </tbody>
    </table>
    <br>
    <a href="cadastrar.php">Cadastrar novo Produto</a>
    <br>
    <br>
    <a href="cadastrarPedido.php">Cadastrar Novo pedido</a>
</body>
</html>