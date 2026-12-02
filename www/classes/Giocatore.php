<?php
class Giocatore
{
    private ?int $id;
    private string $nome;
    private string $squadra;
    private string $ruolo;
    private float $puntiPartita;
    private string $descrizione;

    public function __construct(?int $id, string $nome, string $squadra, string $ruolo, float $puntiPartita, string $descrizione)
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->squadra = $squadra;
        $this->ruolo = $ruolo;
        $this->puntiPartita = $puntiPartita;
        $this->descrizione = $descrizione;
    }

    public function getId(): ?int { return $this->id; }
    public function getNome(): string { return $this->nome; }
    public function getSquadra(): string { return $this->squadra; }
    public function getRuolo(): string { return $this->ruolo; }
    public function getPuntiPartita(): float { return $this->puntiPartita; }
    public function getDescrizione(): string { return $this->descrizione; }

    public static function daRiga(array $r): Giocatore
    {
        return new Giocatore((int)$r['id'], $r['nome'], $r['squadra'], $r['ruolo'], (float)$r['punti_partita'], (string)$r['descrizione']);
    }

    public static function tutti(PDO $pdo): array
    {
        $righe = $pdo->query('SELECT * FROM giocatori ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
        return array_map([self::class, 'daRiga'], $righe);
    }

    public static function trova(PDO $pdo, int $id): ?Giocatore
    {
        $st = $pdo->prepare('SELECT * FROM giocatori WHERE id = ?');
        $st->execute([$id]);
        $r = $st->fetch(PDO::FETCH_ASSOC);
        return $r ? self::daRiga($r) : null;
    }

    // INSERT se l'id è nullo, altrimenti UPDATE
    public function salva(PDO $pdo): void
    {
        if ($this->id === null) {
            $st = $pdo->prepare('INSERT INTO giocatori (nome, squadra, ruolo, punti_partita, descrizione) VALUES (?,?,?,?,?)');
            $st->execute([$this->nome, $this->squadra, $this->ruolo, $this->puntiPartita, $this->descrizione]);
            $this->id = (int)$pdo->lastInsertId();
        } else {
            $st = $pdo->prepare('UPDATE giocatori SET nome=?, squadra=?, ruolo=?, punti_partita=?, descrizione=? WHERE id=?');
            $st->execute([$this->nome, $this->squadra, $this->ruolo, $this->puntiPartita, $this->descrizione, $this->id]);
        }
    }

    public function elimina(PDO $pdo): void
    {
        $st = $pdo->prepare('DELETE FROM giocatori WHERE id = ?');
        $st->execute([$this->id]);
    }
}
