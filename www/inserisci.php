<?php
require 'config.php';

// Pagina riservata: se non sono loggato vado al login
if (!isset($_SESSION['id_utente'])) {
    header('Location: login.php');
    exit;
}

// Valori iniziali del form
$riga = array(
    'id' => 0,
    'nome' => '',
    'squadra' => '',
    'ruolo' => '',
    'punti_partita' => '',
    'descrizione' => ''
);
$errore = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //  Metto i dati del form dentro l'array
    $riga['nome'] = trim($_POST['nome']);
    $riga['squadra'] = trim($_POST['squadra']);
    $riga['ruolo'] = $_POST['ruolo'];
    $riga['punti_partita'] = $_POST['punti_partita'];
    $riga['descrizione'] = trim($_POST['descrizione']);

    //  Creo l'oggetto Giocatore con quei dati
    $g = new Giocatore($riga);

    //  Controllo i dati e, se sono corretti, salvo
    $errore = $g->controllaDati($ruoli);
    if ($errore == '') {
        $g->inserisci($pdo);
        header('Location: index.php');
        exit;
    }
}

require 'header.php';
?>
<h1>Inserisci un giocatore</h1>

<?php if ($errore != '') { ?>
    <p class="errore"><?php echo pulisci($errore); ?></p>
<?php } ?>

<form method="post">
    <label for="nome">Nome</label>
    <input type="text" id="nome" name="nome" required value="<?php echo pulisci($riga['nome']); ?>">

    <label for="squadra">Squadra</label>
    <input type="text" id="squadra" name="squadra" required value="<?php echo pulisci($riga['squadra']); ?>">

    <label for="ruolo">Ruolo</label>
    <select id="ruolo" name="ruolo">
        <?php foreach ($ruoli as $r) { ?>
            <option value="<?php echo pulisci($r); ?>" <?php if ($r == $riga['ruolo']) { echo 'selected'; } ?>><?php echo pulisci($r); ?></option>
        <?php } ?>
    </select>

    <label for="punti">Punti a partita</label>
    <input type="number" id="punti" name="punti_partita" step="0.1" min="0" required value="<?php echo pulisci($riga['punti_partita']); ?>">

    <label for="descrizione">Descrizione</label>
    <textarea id="descrizione" name="descrizione" rows="4"><?php echo pulisci($riga['descrizione']); ?></textarea>

    <button type="submit">Invia</button>
</form>

<p><a class="btn grigio" href="gestisci.php">Elimina elementi</a></p>
<?php require 'footer.php'; ?>
