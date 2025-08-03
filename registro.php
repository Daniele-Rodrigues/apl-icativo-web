<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastro</title>
    <link rel="shortcut icon" href="./src/imagens/logo.png" type="image/x-icon">
  <link rel="stylesheet" href="style-login.css">
  <link rel="stylesheet" href="reset-login.css">
</head>
<body>
  <div class="container">
    <h2>Criar Conta</h2>
    <form action="salvar_registro.php" method="POST">
      <input type="text" name="nome" placeholder="Nome completo" required>
      <input type="email" name="email" placeholder="Seu e-mail" required>
      <input type="password" name="senha" placeholder="Senha" required>
      <button type="submit">Cadastrar</button>
    </form>
    <p>Já tem conta? <a href="login.php">Faça login</a></p>
  </div>
</body>
</html>
