<?php
require 'config.php';

// Se sono già loggato vado alla home
if (isset($_SESSION['id_utente'])) {
    header('Location: index.php');
    exit;
}

$errore = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //  Leggo i dati del form
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    //  Cerco l'utente nel database
    $st = $pdo->prepare('SELECT * FROM utenti WHERE username = ?');
    $st->execute(array($username));
    $riga = $st->fetch();

    if (!$riga) {
        // Username inesistente
        $errore = 'Username o password non corretti.';
    } else {
        //  Creo l'oggetto Utente e controllo la password con password_verify
        $utente = new Utente($riga);
        if ($utente->passwordCorretta($password)) {
            //  Login riuscito: salvo i dati nella sessione
            session_regenerate_id(true);
            $_SESSION['id_utente'] = $utente->getId();
            $_SESSION['username'] = $utente->getUsername();
            header('Location: index.php');
            exit;
        } else {
            $errore = 'Username o password non corretti.';
        }
    }
}

require 'header.php';
?>
<h1>Login</h1>

<?php if (isset($_GET['registrato'])) { ?>
    <p class="ok">Registrazione completata: ora puoi accedere.</p>
<?php } ?>

<?php if ($errore != '') { ?>
    <p class="errore"><?php echo pulisci($errore); ?></p>
<?php } ?>

<form method="post">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Accedi</button>
</form>
<p>Non hai un account? <a href="registrazione.php">Registrati</a></p>
<?php require 'footer.php'; ?>
