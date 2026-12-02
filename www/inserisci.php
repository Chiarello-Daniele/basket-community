<?php
require_once 'config.php';
richiediLogin();
$errore = '';
$g = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $g = giocatoreDaPost(null);
    if ($g) {
        $g->salva($pdo);
        header('Location: index.php');
        exit;
    }
    $errore = 'Dati non validi: controlla i campi.';
}
require 'header.php';
?>
<h1>Inserisci un giocatore</h1>
<?php if ($errore): ?><p class="errore"><?= e($errore) ?></p><?php endif; ?>
<form method="post">
    <?php include 'form_campi.php'; ?>
    <button type="submit">Invia</button>
</form>
<p><a class="btn grigio" href="gestisci.php">Elimina elementi</a></p>
<?php require 'footer.php'; ?>
