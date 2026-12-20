<?php


//  Avvio della sessione (serve per ricordare chi ha fatto il login)
session_start();

//  Dati per collegarsi al database (arrivano dal file compose.yaml)
$host = getenv('DB_HOST');
$nome_db = getenv('DB_NAME');
$utente_db = getenv('DB_USER');
$password_db = getenv('DB_PASSWORD');

//  Connessione al database
try {
    $pdo = new PDO('mysql:host=' . $host . ';dbname=' . $nome_db . ';charset=utf8mb4', $utente_db, $password_db);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $errore) {
    die('Errore di connessione al database.');
}

//  Classi del progetto
require 'classes/Giocatore.php';
require 'classes/Utente.php';

//  Elenco dei ruoli possibili
$ruoli = array('Playmaker', 'Guardia', 'Ala piccola', 'Ala grande', 'Centro');

//  Funzione per stampare i testi in sicurezza nella pagina HTML
function pulisci($testo)
{
    return htmlspecialchars($testo, ENT_QUOTES, 'UTF-8');
}
