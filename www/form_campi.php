<?php /* Campi del form riusati da inserimento e modifica. Variabile attesa: $g (Giocatore|null) */ ?>
<label for="nome">Nome</label>
<input type="text" id="nome" name="nome" required value="<?= $g ? e($g->getNome()) : '' ?>">
<label for="squadra">Squadra</label>
<input type="text" id="squadra" name="squadra" required value="<?= $g ? e($g->getSquadra()) : '' ?>">
<label for="ruolo">Ruolo</label>
<select id="ruolo" name="ruolo" required>
    <?php foreach (RUOLI as $r): ?>
    <option <?= ($g && $g->getRuolo() === $r) ? 'selected' : '' ?>><?= e($r) ?></option>
    <?php endforeach; ?>
</select>
<label for="punti">Punti a partita</label>
<input type="number" id="punti" name="punti_partita" step="0.1" min="0" required value="<?= $g ? e($g->getPuntiPartita()) : '' ?>">
<label for="descrizione">Descrizione</label>
<textarea id="descrizione" name="descrizione" rows="4"><?= $g ? e($g->getDescrizione()) : '' ?></textarea>
