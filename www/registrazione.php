<?php
require_once 'config.php';
if (utenteLoggato()) { header('Location: index.php'); exit; }

$errore = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $conferma = $_POST['conferma'] ?? '';

    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
        $errore = 'Lo username deve avere da 3 a 30 caratteri (lettere, numeri o _).';
    } elseif (strlen($password) < 8) {
        $errore = 'La password deve avere almeno 8 caratteri.';
    } elseif ($password !== $conferma) {
        $errore = 'Le due password non coincidono.';
    } else {
        try {
            Utente::registra($pdo, $username, $password);
            header('Location: login.php?registrato=1');
            exit;
        } catch (PDOException $ex) {
            // 23000 = violazione del vincolo UNIQUE (username già usato)
            $errore = ($ex->getCode() === '23000')
                ? 'Username già in uso, scegline un altro.'
                : 'Errore durante la registrazione.';
        }
    }
}
require 'header.php';
?>
<h1>Registrazione</h1>
<?php if ($errore): ?><p class="errore"><?= e($errore) ?></p><?php endif; ?>
<form method="post">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" required maxlength="30" value="<?= e($username) ?>">
    <label for="password">Password (min. 8 caratteri)</label>
    <input type="password" id="password" name="password" required minlength="8">
    <label for="conferma">Conferma password</label>
    <input type="password" id="conferma" name="conferma" required minlength="8">
    <button type="submit">Registrati</button>
</form>
<p>Hai già un account? <a href="login.php">Accedi</a></p>
<?php require 'footer.php'; ?>
