<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <form action="Auth.php" method="post">
        <label for="email">E-mail:</label>
        <br>
        <input type="text" id="email" name="email" required>
        <br><br>
        <label for="senha">Senha:</label>
        <br>
        <input type="password" id="senha" name="senha" required>
        <br><br>
        <button type="submit">Entrar</button>
    </form>
</body>
</html>