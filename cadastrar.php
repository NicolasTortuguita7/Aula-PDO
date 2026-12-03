<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Novo Produto</title>
</head>
<body>
    <h1>Cadastrar Produto</h1>
    <form action="salvar.php" method="post">
        <label>Nome</label>
        <input type="text" name="nome" placeholder="Digite o nome do Produto"required>
        <br>
        <label>Preço:</label>
       <input type="number" name="preco" step="0.01" required>
        <br>
        <label>Quantidade:</label>
       <input type="number" name="quantidade" min="0" required>

        <button type="submit">Cadastrar</button>
    </form>
</body>
</html>