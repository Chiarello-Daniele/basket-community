<?php
require 'config.php';

// Leggo tutti i giocatori dal database
$st = $pdo->query('SELECT * FROM giocatori ORDER BY id DESC');
$righe = $st->fetchAll();

// Se l'utente è loggato mi segno il suo id, altrimenti 0
$id_utente = 0;
if (isset($_SESSION['id_utente'])) {
    $id_utente = $_SESSION['id_utente'];
}

require 'header.php';
?>
<h1>I giocatori della community</h1>

<table>
    <tr>
        <th>Nome</th>
        <th>Squadra</th>
        <th>Ruolo</th>
        <th>Punti/partita</th>
        <th>Descrizione</th>
        <th>Valutazione</th>
    </tr>
    <?php foreach ($righe as $riga) { ?>
        <?php
        // Creo un oggetto Giocatore con la riga letta dal database
        $g = new Giocatore($riga);
        $positivi = $g->contaPositivi($pdo);
        $negativi = $g->contaNegativi($pdo);
        $mio_voto = $g->votoDellUtente($pdo, $id_utente);
        ?>
        <tr>
            <td><?php echo pulisci($g->getNome()); ?></td>
            <td><?php echo pulisci($g->getSquadra()); ?></td>
            <td><?php echo pulisci($g->getRuolo()); ?></td>
            <td><?php echo pulisci($g->getPuntiPartita()); ?></td>
            <td><?php echo pulisci($g->getDescrizione()); ?></td>
            <td>
                <?php if ($id_utente > 0) { ?>
                    <!-- Utente loggato: pulsanti per votare -->
                    <form method="post" action="vota.php" class="voti">
                        <input type="hidden" name="id_giocatore" value="<?php echo $g->getId(); ?>">
                        <button type="submit" name="voto" value="su" class="pollice <?php if ($mio_voto == 1) { echo 'attivo'; } ?>">👍 <?php echo $positivi; ?></button>
                        <button type="submit" name="voto" value="giu" class="pollice <?php if ($mio_voto == -1) { echo 'attivo'; } ?>">👎 <?php echo $negativi; ?></button>
                    </form>
                <?php } else { ?>
                    <!-- Utente non loggato: vede solo i totali -->
                    👍 <?php echo $positivi; ?> &nbsp; 👎 <?php echo $negativi; ?>
                <?php } ?>
            </td>
        </tr>
    <?php } ?>
    <?php if (count($righe) == 0) { ?>
        <tr><td colspan="6">Nessun giocatore presente.</td></tr>
    <?php } ?>
</table>
<?php require 'footer.php'; ?>
