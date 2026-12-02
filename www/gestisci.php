<?php
require_once 'config.php';
richiediLogin();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['elimina_id'])) {
    $g = Giocatore::trova($pdo, (int)$_POST['elimina_id']);
    if ($g) $g->elimina($pdo);
    header('Location: gestisci.php');
    exit;
}
require 'header.php';
$giocatori = Giocatore::tutti($pdo);
?>
<h1>Gestione giocatori</h1>
<table>
    <tr><th>Nome</th><th>Squadra</th><th>Ruolo</th><th>Azioni</th></tr>
    <?php foreach ($giocatori as $g): ?>
    <tr>
        <td><?= e($g->getNome()) ?></td>
        <td><?= e($g->getSquadra()) ?></td>
        <td><?= e($g->getRuolo()) ?></td>
        <td class="azioni">
            <a class="btn" href="modifica.php?id=<?= $g->getId() ?>">Modifica</a>
            <form method="post" data-nome="<?= e($g->getNome()) ?>">
                <input type="hidden" name="elimina_id" value="<?= $g->getId() ?>">
                <button type="submit" class="rosso">Elimina</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$giocatori): ?><tr><td colspan="4">Nessun giocatore presente.</td></tr><?php endif; ?>
</table>
<script>
document.querySelectorAll('form[data-nome]').forEach(function (f) {
    f.addEventListener('submit', function (ev) {
        if (!confirm('Eliminare ' + f.dataset.nome + '?')) ev.preventDefault();
    });
});
</script>
<?php require 'footer.php'; ?>
