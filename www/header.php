<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Basket Community</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <span class="logo">🏀 Basket Community</span>
    <a href="index.php">Giocatori</a>
    <?php if (utenteLoggato()): ?>
        <a href="inserisci.php">Inserisci</a>
        <a href="gestisci.php">Gestisci</a>
        <span class="utente">👤 <?= e($_SESSION['username']) ?></span>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Login</a>
        <a href="registrazione.php">Registrati</a>
    <?php endif; ?>
</nav>
<main>
