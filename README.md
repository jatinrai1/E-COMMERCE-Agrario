# 🌿 Agrario E-Commerce

Piattaforma web di e-commerce sviluppata per la vendita online dei prodotti dell'Istituto Aicardi (piante aromatiche: rosmarino, salvia, menta e basilico).  
Progetto scolastico realizzato in **5ª superiore** in un team di 2 persone, con architettura **PHP + MySQL/MariaDB** e gestione degli accessi tramite **sessioni PHP**.

> 🌐 **Demo Live:** [https://agrarioecom.altervista.org/](https://agrarioecom.altervista.org/) <br>
> 📄 **Documentazione:** [Presentazione del progetto](https://canva.link/vppu4w0fcpidql8)

---

## 🔑 Credenziali Demo (per testare la piattaforma)

Per provare subito le funzionalità del sito senza dover creare un nuovo account:

| Ruolo | Email | Password |
| :--- | :--- | :--- |
| **Amministratore** | `admin@esempio.it` | `admin123` |
| **Cliente** | `luca.verdi@esempio.it` | `test1234` |

*(Il database presente nella repository contiene esclusivamente dati fittizi di prova.)*

---

## 🌍 Ambiente Locale vs Demo Online

- **Su GitHub (ambiente locale):** il codice sorgente presente in questa repository è configurato per funzionare in locale tramite **XAMPP** (`localhost`, utente `root`, database `agrarioecom`), così da poter essere scaricato e testato facilmente sul proprio computer.
- **Online (Altervista):** la demo live è pubblicata su **Altervista** con un database MySQL ospitato sull'hosting e le relative credenziali di produzione configurate direttamente lato server (non incluse su GitHub per motivi di sicurezza).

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
