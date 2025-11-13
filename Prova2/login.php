<?php
// login.php
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema</title>
</head>
<body>
    <h1>Login</h1>
    <?php if (isset($_GET['erro'])): ?>
        <p style="color:red;">Usuário ou senha invalidos.</p>
    <?php endif; ?>
    <?php if (isset($_GET['msg'])): ?>
        <p style="color:green;"><?php echo htmlspecialchars($_GET['msg']); ?></p>
    <?php endif; ?>
    <form action="process_login.php" method="post">
        <label for="usuario">Usuário ou Email:</label><br>
        <input type="text" id="usuario" name="usuario" required><br><br>

        <label for="senha">Senha:</label><br>
        <input type="password" id="senha" name="senha" required><br><br>

        <button type="submit">Entrar</button>
    </form>

    <p>
        <a href="forgot_password.php">Esqueci a senha</a>
    </p>
</body>
</html>
