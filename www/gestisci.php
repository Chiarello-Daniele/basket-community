<?php
require 'config.php';

// Pagina riservata: se non sono loggato vado al login
if (!isset($_SESSION['id_utente'])) {
    header('Location: login.php');
    exit;
}

// Se è stato premuto "Elimina" (la conferma l'ha già chiesta il browser)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['elimina_id'];

    // Cerco il giocatore, creo l'oggetto e lo elimino
    $st = $pdo->prepare('SELECT * FROM giocatori WHERE id = ?');
    $st->execute(array($id));
    $riga = $st->fetch();
    if ($riga) {
        $g = new Giocatore($riga);
        $g->elimina($pdo);
    }
    header('Location: gestisci.php');
    exit;
}

// Leggo tutti i giocatori
$st = $pdo->query('SELECT * FROM giocatori ORDER BY id DESC');
$righe = $st->fetchAll();

require 'header.php';
?>
<h1>Gestione giocatori</h1>

<table>
    <tr>
        <th>Nome</th>
        <th>Squadra</th>
        <th>Ruolo</th>
        <th>Azioni</th>
    </tr>
    <?php foreach ($righe as $riga) { ?>
        <?php $g = new Giocatore($riga); ?>
        <tr>
            <td><?php echo pulisci($g->getNome()); ?></td>
            <td><?php echo pulisci($g->getSquadra()); ?></td>
            <td><?php echo pulisci($g->getRuolo()); ?></td>
            <td class="azioni">
                <a class="btn" href="modifica.php?id=<?php echo $g->getId(); ?>">Modifica</a>

                <form method="post" onsubmit="return confirm('Vuoi eliminare questo giocatore?');">
                    <input type="hidden" name="elimina_id" value="<?php echo $g->getId(); ?>">
                    <button type="submit" class="rosso">Elimina</button>
                </form>
            </td>
        </tr>
    <?php } ?>
    <?php if (count($righe) == 0) { ?>
        <tr><td colspan="4">Nessun giocatore presente.</td></tr>
    <?php } ?>
</table>
<?php require 'footer.php'; ?>
