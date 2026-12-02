<?php
require_once 'config.php';
richiediLogin();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$g = Giocatore::trova($pdo, $id);
if (!$g) { header('Location: gestisci.php'); exit; }

$errore = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nuovo = giocatoreDaPost($id);
    if ($nuovo) {
        $nuovo->salva($pdo);
        header('Location: index.php');
        exit;
    }
    $errore = 'Dati non validi: controlla i campi.';
}
require 'header.php';
?>
<h1>Modifica giocatore</h1>
<?php if ($errore): ?><p class="errore"><?= e($errore) ?></p><?php endif; ?>
<form method="post">
    <input type="hidden" name="id" value="<?= $id ?>">
    <?php include 'form_campi.php'; ?>
    <button type="submit">Salva</button>
</form>
<p><a class="btn grigio" href="gestisci.php">Annulla</a></p>
<?php require 'footer.php'; ?>
