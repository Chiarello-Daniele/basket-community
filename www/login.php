<?php
require_once 'config.php';
if (utenteLoggato()) { header('Location: index.php'); exit; }

$errore = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $utente = Utente::trovaPerUsername($pdo, $username);
    if ($utente && $utente->verificaPassword($password)) {
        session_regenerate_id(true); // evita il session fixation
        $_SESSION['utente_id'] = $utente->getId();
        $_SESSION['username'] = $utente->getUsername();
        header('Location: index.php');
        exit;
    }
    // Messaggio generico: non si rivela se esiste lo username
    $errore = 'Username o password non corretti.';
}
require 'header.php';
?>
<h1>Login</h1>
<?php if (isset($_GET['registrato'])): ?><p class="ok">Registrazione completata: ora puoi accedere.</p><?php endif; ?>
<?php if ($errore): ?><p class="errore"><?= e($errore) ?></p><?php endif; ?>
<form method="post">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" required value="<?= e($_POST['username'] ?? '') ?>">
    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>
    <button type="submit">Accedi</button>
</form>
<p>Non hai un account? <a href="registrazione.php">Registrati</a></p>
<?php require 'footer.php'; ?>
