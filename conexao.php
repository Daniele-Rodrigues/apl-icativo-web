<?php
$host = "localhost";
$user = "root"; // padrão do XAMPP
$senha = "";    // senha em branco no XAMPP
$banco = "gerenciador_tarefas";

$con = new mysqli($host, $user, $senha, $banco);

if ($con->connect_error) {
    die("Falha na conexão: " . $con->connect_error);
}
?>
