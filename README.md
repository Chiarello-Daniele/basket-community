# Basket Community

Community sul basket realizzata in PHP e MySQL con Docker: elenco giocatori,
registrazione e login (password salvate con hash), inserimento, modifica ed
eliminazione dei giocatori.

## Avvio

1. Copia `.env.example` in `.env` e scegli le tue password.
2. Avvia i container:
   ```
   docker compose up --build -d
   ```
3. Apri il sito: http://localhost:8081
4. phpMyAdmin: http://localhost:8083 (credenziali del file `.env`)

## Note

- Il database viene creato al primo avvio da `db/init.sql`.
- Per ricreare il database da zero: `docker compose down -v` e poi di nuovo `docker compose up --build -d`.
