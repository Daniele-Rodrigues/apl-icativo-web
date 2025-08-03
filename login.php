<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  
    <link rel="shortcut icon" href="./src/imagens/logo.png" type="image/x-icon">
  <link rel="stylesheet" href="style-login.css">
  <link rel="stylesheet" href="reset-login.css">
</head>
<body>
  <div class="container">
    <h2>Entrar</h2>
    <form action="valida_login.php" method="POST">
      <input type="email" name="email" placeholder="E-mail" required>
      <input type="password" name="senha" placeholder="Senha" required>
      <button type="submit">Entrar</button>
    </form>
    <p>Ainda não tem conta? <a href="registro.php">Cadastre-se aqui</a></p>
  </div>
</body>
</html>

