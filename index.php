<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciador de tarefas</title>
    <link rel="shortcut icon" href="./src/imagens/logo.png" type="image/x-icon">
<link rel="stylesheet" href="./src/css/estilos.css">
<link rel="stylesheet" href="./src/css/reset.css">
<link rel="stylesheet" href="./src/css/responsivo.css">


</head>
<body>
    <header>
    <h1>Gerenciador de Tarefas</h1>
  </header>

  <div class="container">
    <h2>Minhas Tarefas</h2>
    <form action="adicionar.php" method="POST">
  <input type="text" name="titulo" placeholder="Digite sua tarefa" required>
  <button type="submit">Adicionar</button>
</form>

    <div id="listaTarefas"></div>
  </div>
  <?php
include("conexao.php");

$sql = "SELECT * FROM tarefas ORDER BY criado_em DESC";
$resultado = $con->query($sql);

echo "<ul>";
if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $classe = $row['status'] == 'concluida' ? 'concluida' : '';
        echo "<li class='$classe'>
                {$row['titulo']}
                <span>
                    <a href='concluir.php?id={$row['id']}'>✔</a>
                    <a href='excluir.php?id={$row['id']}'>🗑</a>
                </span>
              </li>";
    }
} else {
    echo "<li>Nenhuma tarefa cadastrada</li>";
}
echo "</ul>";
?>

  <script src="src/js/index.js"></script>
</body>
<p>
  Bem-vindo, <strong><?php echo $_SESSION['usuario_nome']; ?></strong> |
  <a href="logout.php">Sair</a>
</p>

</html>