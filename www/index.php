<?php require 'header.php'; $giocatori = Giocatore::tutti($pdo); ?>
<h1>I giocatori della community</h1>
<table>
    <tr><th>Nome</th><th>Squadra</th><th>Ruolo</th><th>Punti/partita</th><th>Descrizione</th></tr>
    <?php foreach ($giocatori as $g): ?>
    <tr>
        <td><?= e($g->getNome()) ?></td>
        <td><?= e($g->getSquadra()) ?></td>
        <td><?= e($g->getRuolo()) ?></td>
        <td><?= e($g->getPuntiPartita()) ?></td>
        <td><?= e($g->getDescrizione()) ?></td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$giocatori): ?><tr><td colspan="5">Nessun giocatore presente.</td></tr><?php endif; ?>
</table>
<?php require 'footer.php'; ?>
