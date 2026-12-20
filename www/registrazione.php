<?php
require 'config.php';

// Se sono già loggato non serve registrarsi
if (isset($_SESSION['id_utente'])) {
    header('Location: index.php');
    exit;
}

$errore = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Leggo i dati del form
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $conferma = $_POST['conferma'];

    //  Controllo i dati uno alla volta
    if (strlen($username) < 3 || strlen($username) > 30) {
        $errore = 'Lo username deve avere da 3 a 30 caratteri.';
    } elseif (strlen($password) < 8) {
        $errore = 'La password deve avere almeno 8 caratteri.';
    } elseif ($password != $conferma) {
        $errore = 'Le due password non coincidono.';
    } else {
        //  Controllo che lo username non esista già
        $st = $pdo->prepare('SELECT id FROM utenti WHERE username = ?');
        $st->execute(array($username));
        $esiste = $st->fetch();

        if ($esiste) {
            $errore = 'Username già in uso, scegline un altro.';
        } else {
            //  Modulo 6: trasformo la password in hash (la password in chiaro NON si salva)
            $hash = password_hash($password, PASSWORD_DEFAULT);

            //  Salvo username e hash nella tabella utenti
            $st = $pdo->prepare('INSERT INTO utenti (username, password_hash) VALUES (?, ?)');
            $st->execute(array($username, $hash));

            header('Location: login.php?registrato=1');
            exit;
        }
    }
}

require 'header.php';
?>
<h1>Registrazione</h1>

<?php if ($errore != '') { ?>
    <p class="errore"><?php echo pulisci($errore); ?></p>
<?php } ?>

<form method="post">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" required value="<?php echo pulisci($username); ?>">

    <label for="password">Password (minimo 8 caratteri)</label>
    <input type="password" id="password" name="password" required>

    <label for="conferma">Conferma password</label>
    <input type="password" id="conferma" name="conferma" required>

    <button type="submit">Registrati</button>
</form>
<p>Hai già un account? <a href="login.php">Accedi</a></p>
<?php require 'footer.php'; ?>
