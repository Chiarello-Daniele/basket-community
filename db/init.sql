USE CommunityHub;

CREATE TABLE IF NOT EXISTS giocatori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    squadra VARCHAR(100) NOT NULL,
    ruolo VARCHAR(30) NOT NULL,
    punti_partita DECIMAL(4,1) NOT NULL DEFAULT 0,
    descrizione TEXT
) CHARACTER SET utf8mb4;

CREATE TABLE IF NOT EXISTS utenti (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
) CHARACTER SET utf8mb4;

CREATE TABLE IF NOT EXISTS valutazioni (
    id_giocatore INT NOT NULL,
    id_utente INT NOT NULL,
    voto TINYINT NOT NULL,
    PRIMARY KEY (id_giocatore, id_utente),
    FOREIGN KEY (id_giocatore) REFERENCES giocatori(id) ON DELETE CASCADE,
    FOREIGN KEY (id_utente) REFERENCES utenti(id) ON DELETE CASCADE
) CHARACTER SET utf8mb4;

INSERT INTO giocatori (nome, squadra, ruolo, punti_partita, descrizione) VALUES
('Stephen Curry', 'Golden State Warriors', 'Playmaker', 24.5, 'Tiratore da tre punti più prolifico della storia NBA.'),
('LeBron James', 'Los Angeles Lakers', 'Ala piccola', 25.7, 'Giocatore completo, tra i migliori marcatori di sempre.'),
('Nikola Jokić', 'Denver Nuggets', 'Centro', 26.0, 'Centro con visione di gioco da playmaker.');
