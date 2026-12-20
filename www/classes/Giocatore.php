<?php
// Modulo 8: classe che rappresenta una riga della tabella "giocatori"
class Giocatore
{
    // Attributi: uno per ogni colonna della tabella
    private $id;
    private $nome;
    private $squadra;
    private $ruolo;
    private $punti_partita;
    private $descrizione;

    // Costruttore: riceve UNA riga (array associativo) restituita dalla query
    public function __construct($riga)
    {
        $this->id = $riga['id'];
        $this->nome = $riga['nome'];
        $this->squadra = $riga['squadra'];
        $this->ruolo = $riga['ruolo'];
        $this->punti_partita = $riga['punti_partita'];
        $this->descrizione = $riga['descrizione'];
    }

    // Metodi per leggere gli attributi
    public function getId()
    {
        return $this->id;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function getSquadra()
    {
        return $this->squadra;
    }

    public function getRuolo()
    {
        return $this->ruolo;
    }

    public function getPuntiPartita()
    {
        return $this->punti_partita;
    }

    public function getDescrizione()
    {
        return $this->descrizione;
    }

    // Metodo che elabora le informazioni: controlla se i dati sono corretti.
    // Restituisce un testo di errore, oppure una stringa vuota se è tutto ok.
    public function controllaDati($ruoli)
    {
        if ($this->nome == '' || $this->squadra == '') {
            return 'Nome e squadra sono obbligatori.';
        }
        if (!in_array($this->ruolo, $ruoli)) {
            return 'Ruolo non valido.';
        }
        if (!is_numeric($this->punti_partita)) {
            return 'I punti a partita devono essere un numero.';
        }
        if ($this->punti_partita < 0) {
            return 'I punti a partita non possono essere negativi.';
        }
        return '';
    }

    // Inserisce il giocatore nel database
    public function inserisci($pdo)
    {
        $sql = 'INSERT INTO giocatori (nome, squadra, ruolo, punti_partita, descrizione) VALUES (?, ?, ?, ?, ?)';
        $st = $pdo->prepare($sql);
        $st->execute(array($this->nome, $this->squadra, $this->ruolo, $this->punti_partita, $this->descrizione));
    }

    // Aggiorna il giocatore nel database
    public function aggiorna($pdo)
    {
        $sql = 'UPDATE giocatori SET nome = ?, squadra = ?, ruolo = ?, punti_partita = ?, descrizione = ? WHERE id = ?';
        $st = $pdo->prepare($sql);
        $st->execute(array($this->nome, $this->squadra, $this->ruolo, $this->punti_partita, $this->descrizione, $this->id));
    }

    // Elimina il giocatore dal database
    public function elimina($pdo)
    {
        $st = $pdo->prepare('DELETE FROM giocatori WHERE id = ?');
        $st->execute(array($this->id));
    }

    // Modulo 9: conta i voti positivi (voto = 1)
    public function contaPositivi($pdo)
    {
        $st = $pdo->prepare('SELECT COUNT(*) AS totale FROM valutazioni WHERE id_giocatore = ? AND voto = 1');
        $st->execute(array($this->id));
        $riga = $st->fetch();
        return $riga['totale'];
    }

    // Modulo 9: conta i voti negativi (voto = -1)
    public function contaNegativi($pdo)
    {
        $st = $pdo->prepare('SELECT COUNT(*) AS totale FROM valutazioni WHERE id_giocatore = ? AND voto = -1');
        $st->execute(array($this->id));
        $riga = $st->fetch();
        return $riga['totale'];
    }

    // Modulo 9: voto dato da un certo utente (1, -1 oppure 0 se non ha votato)
    public function votoDellUtente($pdo, $id_utente)
    {
        $st = $pdo->prepare('SELECT voto FROM valutazioni WHERE id_giocatore = ? AND id_utente = ?');
        $st->execute(array($this->id, $id_utente));
        $riga = $st->fetch();
        if ($riga) {
            return $riga['voto'];
        }
        return 0;
    }
}
