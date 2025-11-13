<?php
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Recuperar Senha</title>
</head>
<body>
    <h1>Esqueci a Senha</h1>

    <?php if (isset($_GET['msg'])): ?>
        <p style="color:green;"><?php echo htmlspecialchars($_GET['msg']); ?></p>
    <?php endif; ?>

    <?php if (isset($_GET['erro'])): ?>
        <p style="color:red;"><?php echo htmlspecialchars($_GET['erro']); ?></p>
    <?php endif; ?>

    <form action="process_forgot.php" method="post">
        <label for="email">E-mail de Cadastro:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <button type="submit">Recuperar Senha</button>
    </form>

    <p><a href="login.php">voltar</a></p>
</body>
</html>
