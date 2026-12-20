<?php
require 'config.php';

// 1. Solo gli utenti loggati possono votare
if (!isset($_SESSION['id_utente'])) {
    header('Location: login.php');
    exit;
}

// 2. La pagina funziona solo se arriva dal form (metodo POST)
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: index.php');
    exit;
}

// 3. Leggo i dati inviati
$id_utente = $_SESSION['id_utente'];
$id_giocatore = (int)$_POST['id_giocatore'];
$scelta = $_POST['voto'];

// 4. Trasformo la scelta in un numero: su = 1, giù = -1
if ($scelta == 'su') {
    $voto_nuovo = 1;
} elseif ($scelta == 'giu') {
    $voto_nuovo = -1;
} else {
    header('Location: index.php');
    exit;
}

// 5. Controllo che il giocatore esista
$st = $pdo->prepare('SELECT id FROM giocatori WHERE id = ?');
$st->execute(array($id_giocatore));
$riga = $st->fetch();
if (!$riga) {
    header('Location: index.php');
    exit;
}

// 6. Cerco se questo utente ha già votato questo giocatore
$st = $pdo->prepare('SELECT voto FROM valutazioni WHERE id_giocatore = ? AND id_utente = ?');
$st->execute(array($id_giocatore, $id_utente));
$voto_vecchio = $st->fetch();

if (!$voto_vecchio) {
    // Non aveva votato: inserisco il voto
    $st = $pdo->prepare('INSERT INTO valutazioni (id_giocatore, id_utente, voto) VALUES (?, ?, ?)');
    $st->execute(array($id_giocatore, $id_utente, $voto_nuovo));
} elseif ($voto_vecchio['voto'] == $voto_nuovo) {
    // Ha premuto di nuovo lo stesso pulsante: tolgo il voto
    $st = $pdo->prepare('DELETE FROM valutazioni WHERE id_giocatore = ? AND id_utente = ?');
    $st->execute(array($id_giocatore, $id_utente));
} else {
    // Ha premuto il pulsante opposto: aggiorno il voto
    $st = $pdo->prepare('UPDATE valutazioni SET voto = ? WHERE id_giocatore = ? AND id_utente = ?');
    $st->execute(array($voto_nuovo, $id_giocatore, $id_utente));
}

// 7. Torno alla lista
header('Location: index.php');
exit;
