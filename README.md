# 🌿 Agrario E-Commerce

Piattaforma web di e-commerce sviluppata per la vendita online dei prodotti dell'Istituto Aicardi (piante aromatiche: rosmarino, salvia, menta e basilico).  
Progetto scolastico realizzato in **5ª superiore** in un team di 2 persone, con architettura **PHP + MySQL/MariaDB** e gestione degli accessi tramite **sessioni PHP**.

> 🌐 **Demo Live:** *(inserisci qui il tuo link appena il DNS è attivo, es. `https://tuonomesito.altervista.org`)*  
> 📄 **Documentazione:** [Presentazione del progetto (PDF)](docs/presentazione.pdf)

---

## ✨ Funzionalità Principali

### 👤 Area Cliente
- **Registrazione e Login:** autenticazione con gestione della sessione (`$_SESSION`) e distinzione dei ruoli (`cliente` / `amministratore`).
- **Catalogo Dinamico:** visualizzazione dei prodotti letti dal database con descrizione, prezzo e disponibilità aggiornata in tempo reale.
- **Carrello:** aggiunta, riepilogo, calcolo del totale e rimozione dei prodotti selezionati.
- **Gestione Ordini:** invio dell'ordine con indirizzo e telefono e consultazione dello storico personale con stato aggiornato (*in lavorazione*, *spedito*, *consegnato*).

### 🛠️ Area Amministratore
- **Accesso Protetto:** pannello riservato agli utenti con ruolo `amministratore`.
- **Gestione Magazzino (CRUD):** modifica di quantità disponibili, prezzi e descrizioni dei prodotti.
- **Controllo Ordini:** visione globale degli ordini effettuati dai clienti, aggiornamento dello stato e separazione degli ordini consegnati.
- **Richieste Amministratore:** approvazione o rifiuto delle richieste di promozione ad account amministratore.

---

## 🗄️ Struttura del Database (`agrarioecom`)

Database relazionale **MySQL / MariaDB** (motore `InnoDB`, codifica `utf8mb4_general_ci`) composto da 5 tabelle:

| Tabella | Descrizione |
| :--- | :--- |
| `utenti` | Anagrafica utenti, credenziali, ruolo (`cliente` / `amministratore`) e stato richiesta admin. |
| `prodotti` | Catalogo dei prodotti con nome, descrizione, quantità disponibile e prezzo. |
| `carrello` | Prodotti temporaneamente aggiunti al carrello per singolo utente. |
| `ordini` | Testata ordini con riferimento al cliente, data, stato, telefono, indirizzo e controllo consegna. |
| `dettagli_ordini` | Relazione tra ordini e prodotti con quantità ordinata. |

---

## 🛠️ Tecnologie Utilizzate

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)

- **Backend:** PHP 8 con sessioni per la gestione degli accessi e delle operazioni CRUD.
- **Database:** MySQL / MariaDB (`agrarioecom.sql`).
- **Frontend:** HTML5 e CSS3.
- **Ambiente di sviluppo locale:** XAMPP (Apache + phpMyAdmin).

---

## 💻 Come Avviare il Progetto in Locale (XAMPP)

1. **Clona la repository** dentro la cartella `htdocs` di XAMPP:
   ```bash
   git clone [https://github.com/jatinrai1/agrario-ecom.git](https://github.com/jatinrai1/agrario-ecom.git)
