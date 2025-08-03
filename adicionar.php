<?php
include("conexao.php");

if (isset($_POST['titulo'])) {
    $titulo = $_POST['titulo'];
    $sql = "INSERT INTO tarefas (titulo) VALUES ('$titulo')";
    $con->query($sql);
}
header("Location: index.php");
?>
