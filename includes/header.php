<?php
// Incluir configuração
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styless.css">
    <title>Sistema Web</title>
</head>
<body>
    <div class="particulas"></div>

    
    <nav class="navegacao">
        <div class="logo">
            <img src="image/logo.png" "alt="AngoSinais Logo">
            <span>AngoSinais</span>
        </div>
        <ul class="menu">
            
            <li><a href="index.php" class="menu-link">Home</a></li>


            <?php if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
        <!-- 🔓 Se o usuário está logado -->
        <li><a href="perfil.php" class="menu-link">Perfil</a></li>
        <li><a href="logout.php" class="menu-link">Sair</a></li>
        <li><a href="AngoSinais.php" class="menu-link">AngoSinais</a></li>
        <li><a href="como-funciona.php" class="menu-link">Como Funciona</a></li>
    <?php else: ?>
        <!-- 🔒 Se o usuário NÃO está logado -->
        <li><a href="registro.php" class="menu-link">Registar</a></li>
        <li><a href="login.php" class="menu-link">Login</a></li>
    <?php endif; ?>
    
        </ul>
    </nav>
