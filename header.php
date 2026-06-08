<?php
// Inicia a sessão para sabermos se o usuário está logado
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Chef Pobre - Receitas econômicas e deliciosas para todas as ocasiões.">
    
    <!--TAG ANTI-PLÁGIO -->
    <meta name="plagiarism" content="Trabalho de Giordano Debenedetti para a cadeira de Desenvolvimento Web II - 2026.1 - IFRS - Canoas">
    
    <title>Chef Pobre - Receitas Econômicas</title>    
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amatic+SC:wght@700&family=Barriecito&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="marca">
            <img src="img/logopng.png" alt="Logo Chapéu de Chef" class="logo-img">
            <a href="index.php" class="titulo">Chef Pobre</a>
        </div>

        <nav class="menu-principal">
            <ul>
                <!-- Links dinâmicos apontando para a página GET ALL filtrada por ID -->
                <li><a href="categoria.php?id=1">Café da Manhã</a></li>
                <li><a href="categoria.php?id=2">Almoço</a></li>
                <li><a href="categoria.php?id=3">Jantar</a></li> 
            </ul>
        </nav>

        <div class="acoes-header">
            <div class="redes-sociais">
                <a href="https://instagram.com" target="_blank" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="https://youtube.com" target="_blank" aria-label="Youtube"><i class="fa-brands fa-youtube"></i></a>
            </div>
            <div class="botoes">
                <!--Se estiver logado, mostra "Sair". Se não, mostra "Login" -->
                <?php if(isset($_SESSION['usuario_id'])): ?>
                    <a href="logout.php" class="btn btn-login">Sair</a>
                    <a href="enviar_receita.php" class="btn btn-receita">Envie sua Receita</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-login">Login</a>
                    <a href="login.php" class="btn btn-receita" title="Faça login para enviar" style="background-color: #ccc; color: #888; border-color:#ccc;">Envie sua Receita</a>
                <?php endif; ?>
            </div>
        </div>
    </header>