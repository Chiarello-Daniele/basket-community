<?php
require 'config.php';

// Pagina riservata: se non sono loggato vado al login
if (!isset($_SESSION['id_utente'])) {
    header('Location: login.php');
    exit;
}

//  Ricavo l'id del giocatore (dalla barra degli indirizzi o dal form)
$id = 0;
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
}
if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];
}

//  Cerco il giocatore nel database
$st = $pdo->prepare('SELECT * FROM giocatori WHERE id = ?');
$st->execute(array($id));
$riga = $st->fetch();

// Se non esiste torno alla gestione
if (!$riga) {
    header('Location: gestisci.php');
    exit;
}

// 3. Creo l'oggetto con i dati attuali
$g = new Giocatore($riga);
$errore = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //  Sostituisco i dati con quelli scritti nel form
    $riga['nome'] = trim($_POST['nome']);
    $riga['squadra'] = trim($_POST['squadra']);
    $riga['ruolo'] = $_POST['ruolo'];
    $riga['punti_partita'] = $_POST['punti_partita'];
    $riga['descrizione'] = trim($_POST['descrizione']);

    //  Nuovo oggetto con i dati modificati
    $g = new Giocatore($riga);

    //  Controllo e salvo
    $errore = $g->controllaDati($ruoli);
    if ($errore == '') {
        $g->aggiorna($pdo);
        header('Location: index.php');
        exit;
    }
}

require 'header.php';
?>
<h1>Modifica giocatore</h1>

<?php if ($errore != '') { ?>
    <p class="errore"><?php echo pulisci($errore); ?></p>
<?php } ?>

<form method="post">
    <input type="hidden" name="id" value="<?php echo $g->getId(); ?>">

    <label for="nome">Nome</label>
    <input type="text" id="nome" name="nome" required value="<?php echo pulisci($g->getNome()); ?>">

    <label for="squadra">Squadra</label>
    <input type="text" id="squadra" name="squadra" required value="<?php echo pulisci($g->getSquadra()); ?>">

    <label for="ruolo">Ruolo</label>
    <select id="ruolo" name="ruolo">
        <?php foreach ($ruoli as $r) { ?>
            <option value="<?php echo pulisci($r); ?>" <?php if ($r == $g->getRuolo()) { echo 'selected'; } ?>><?php echo pulisci($r); ?></option>
        <?php } ?>
    </select>

    <label for="punti">Punti a partita</label>
    <input type="number" id="punti" name="punti_partita" step="0.1" min="0" required value="<?php echo pulisci($g->getPuntiPartita()); ?>">

    <label for="descrizione">Descrizione</label>
    <textarea id="descrizione" name="descrizione" rows="4"><?php echo pulisci($g->getDescrizione()); ?></textarea>

    <button type="submit">Salva</button>
</form>

<p><a class="btn grigio" href="gestisci.php">Annulla</a></p>
<?php require 'footer.php'; ?>
