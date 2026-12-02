<?php
// Classe che rappresenta un utente registrato
class Utente
{
    private ?int $id;
    private string $username;
    private string $passwordHash;

    public function __construct(?int $id, string $username, string $passwordHash)
    {
        $this->id = $id;
        $this->username = $username;
        $this->passwordHash = $passwordHash;
    }

    public function getId(): ?int { return $this->id; }
    public function getUsername(): string { return $this->username; }

    public static function daRiga(array $r): Utente
    {
        return new Utente((int)$r['id'], $r['username'], $r['password_hash']);
    }

    public static function trovaPerUsername(PDO $pdo, string $username): ?Utente
    {
        $st = $pdo->prepare('SELECT * FROM utenti WHERE username = ?');
        $st->execute([$username]);
        $r = $st->fetch(PDO::FETCH_ASSOC);
        return $r ? self::daRiga($r) : null;
    }

    // Registra un nuovo utente: nel database finisce solo l'hash, mai la password in chiaro.
    // Lancia PDOException (codice 23000) se lo username esiste già.
    public static function registra(PDO $pdo, string $username, string $passwordInChiaro): Utente
    {
        $hash = password_hash($passwordInChiaro, PASSWORD_DEFAULT);
        $st = $pdo->prepare('INSERT INTO utenti (username, password_hash) VALUES (?, ?)');
        $st->execute([$username, $hash]);
        return new Utente((int)$pdo->lastInsertId(), $username, $hash);
    }

    // Confronta la password inserita con l'hash memorizzato
    public function verificaPassword(string $passwordInChiaro): bool
    {
        return password_verify($passwordInChiaro, $this->passwordHash);
    }
}
