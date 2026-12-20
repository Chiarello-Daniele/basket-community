<?php
// Classe che rappresenta una riga della tabella "utenti"
class Utente
{
    private $id;
    private $username;
    private $password_hash;

    // Costruttore: riceve UNA riga (array associativo) restituita dalla query
    public function __construct($riga)
    {
        $this->id = $riga['id'];
        $this->username = $riga['username'];
        $this->password_hash = $riga['password_hash'];
    }

    public function getId()
    {
        return $this->id;
    }

    public function getUsername()
    {
        return $this->username;
    }

    // Modulo 6: confronta la password scritta dall'utente con l'hash salvato
    public function passwordCorretta($password)
    {
        return password_verify($password, $this->password_hash);
    }
}
