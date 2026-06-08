<?php
session_start();
session_destroy(); // Apaga todas as credenciais
header("Location: index.php"); // Redireciona pra home
exit;
?>