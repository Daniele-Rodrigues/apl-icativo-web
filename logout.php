<?php
session_start();       // Inicia a sessão
session_destroy();     // Destroi todas as variáveis de sessão
header("Location: login.php"); // Redireciona para a tela de login
exit;
?>
