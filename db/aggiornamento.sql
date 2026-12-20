
CREATE TABLE IF NOT EXISTS valutazioni (
    id_giocatore INT NOT NULL,
    id_utente INT NOT NULL,
    voto TINYINT NOT NULL,
    PRIMARY KEY (id_giocatore, id_utente),
    FOREIGN KEY (id_giocatore) REFERENCES giocatori(id) ON DELETE CASCADE,
    FOREIGN KEY (id_utente) REFERENCES utenti(id) ON DELETE CASCADE
) CHARACTER SET utf8mb4;
