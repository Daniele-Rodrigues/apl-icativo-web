<?php
include("conexao.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "UPDATE tarefas SET status='concluida' WHERE id=$id";
    $con->query($sql);
}
header("Location: index.php");
?>
