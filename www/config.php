<?php
// Sessione PHP (per mantenere il login tra una pagina e l'altra)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = getenv('DB_HOST') ?: 'db';
$db   = getenv('DB_NAME');
$user = getenv('DB_USER');
$pass = getenv('DB_PASSWORD');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Errore di connessione al database.');
}

require_once __DIR__ . '/classes/Giocatore.php';
require_once __DIR__ . '/classes/Utente.php';

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

const RUOLI = ['Playmaker', 'Guardia', 'Ala piccola', 'Ala grande', 'Centro'];

// true se l'utente ha effettuato il login
function utenteLoggato(): bool
{
    return isset($_SESSION['utente_id']);
}

// Da chiamare all'inizio delle pagine riservate: se non c'è login, rimanda alla pagina di accesso
function richiediLogin(): void
{
    if (!utenteLoggato()) {
        header('Location: login.php');
        exit;
    }
}

function giocatoreDaPost(?int $id): ?Giocatore
{
    $nome = trim($_POST['nome'] ?? '');
    $squadra = trim($_POST['squadra'] ?? '');
    $ruolo = $_POST['ruolo'] ?? '';
    $punti = $_POST['punti_partita'] ?? '';
    $descr = trim($_POST['descrizione'] ?? '');
    if ($nome === '' || $squadra === '' || !in_array($ruolo, RUOLI, true) || !is_numeric($punti) || $punti < 0) {
        return null;
    }
    return new Giocatore($id, $nome, $squadra, $ruolo, (float)$punti, $descr);
}
