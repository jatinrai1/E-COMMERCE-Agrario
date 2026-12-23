-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Creato il: Giu 09, 2025 alle 09:53
-- Versione del server: 10.4.32-MariaDB
-- Versione PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `agrarioecom`
--

-- --------------------------------------------------------

--
-- Struttura della tabella `carrello`
--

CREATE TABLE `carrello` (
  `ID_carrello` int(11) NOT NULL,
  `ID_prodotto` int(11) DEFAULT NULL,
  `utente` varchar(50) NOT NULL,
  `quantità` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `carrello`
--

INSERT INTO `carrello` (`ID_carrello`, `ID_prodotto`, `utente`, `quantità`) VALUES
(58, 2, '6', 5),
(59, 3, '6', 6);

-- --------------------------------------------------------

--
-- Struttura della tabella `dettagli_ordini`
--

CREATE TABLE `dettagli_ordini` (
  `ID_ordine` int(11) NOT NULL,
  `ID_prodotto` int(11) NOT NULL,
  `quantità_ordinata` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struttura della tabella `ordini`
--

CREATE TABLE `ordini` (
  `ID_ordine` int(11) NOT NULL,
  `ID_cliente` int(11) NOT NULL,
  `data` date NOT NULL,
  `stato_ordine` varchar(30) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `indirizzo` varchar(150) NOT NULL,
  `ID_prodotto` int(11) NOT NULL,
  `quantità` int(11) NOT NULL,
  `controllo_consegna` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `ordini`
--

INSERT INTO `ordini` (`ID_ordine`, `ID_cliente`, `data`, `stato_ordine`, `telefono`, `indirizzo`, `ID_prodotto`, `quantità`, `controllo_consegna`) VALUES
(43, 2, '2025-05-28', 'in lavorazione', '3330000001', 'Via Roma 10, Test', 2, 2, 0),
(44, 2, '2025-05-28', 'consegnato', '3330000001', 'Via Roma 10, Test', 1, 1, 1),
(45, 2, '2025-05-28', 'spedito', '3330000001', 'Via Roma 10, Test', 5, 3, 0),
(46, 25, '2025-05-28', 'spedito', '3330000002', 'Via Verdi 25, Test', 3, 3, 0),
(47, 25, '2025-05-28', 'consegnato', '3330000002', 'Via Verdi 25, Test', 2, 2, 1);

-- --------------------------------------------------------

--
-- Struttura della tabella `prodotti`
--

CREATE TABLE `prodotti` (
  `ID_prodotto` int(11) NOT NULL,
  `nome` varchar(40) NOT NULL,
  `descrizione` varchar(200) NOT NULL,
  `quantità` int(11) NOT NULL,
  `prezzo` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `prodotti`
--

INSERT INTO `prodotti` (`ID_prodotto`, `nome`, `descrizione`, `quantità`, `prezzo`) VALUES
(1, 'rosmarino', 'Il rosmarino è una pianta aromatica sempreverde con foglie sottili e profumate. Usata in cucina per insaporire piatti, è anche apprezzata per il suo profumo e le proprietà benefiche. Cresce facilmente', 46, 3.00),
(2, 'salvia', 'La salvia è una pianta aromatica con foglie ovali e vellutate, dal profumo intenso. Usata in cucina per insaporire piatti, ha anche proprietà benefiche ed è facile da coltivare in giardini o vasi.', 14, 4.00),
(3, 'menta', 'La menta è una pianta aromatica con foglie verdi e un profumo fresco e intenso. Usata in cucina, tisane e bevande, è apprezzata anche per le sue proprietà rinfrescanti e digestive. Facile da coltivare', 37, 2.90),
(5, 'basilico', 'Il basilico è una pianta aromatica con foglie verdi e profumate, molto usata in cucina, soprattutto per preparare il pesto e insaporire piatti. È facile da coltivare in giardino o in vaso, ama il sole', 57, 3.10);

-- --------------------------------------------------------

--
-- Struttura della tabella `utenti`
--

CREATE TABLE `utenti` (
  `ID_cliente` int(11) NOT NULL,
  `nome` char(30) NOT NULL,
  `cognome` char(30) NOT NULL,
  `email` char(50) NOT NULL,
  `pass` varchar(20) DEFAULT NULL,
  `tipo_utente` char(30) NOT NULL,
  `richiesta_amministratore` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `utenti`
--

INSERT INTO `utenti` (`ID_cliente`, `nome`, `cognome`, `email`, `pass`, `tipo_utente`, `richiesta_amministratore`) VALUES
(1, 'Admin', 'Demo', 'admin@esempio.it', 'admin123', 'amministratore', 0),
(2, 'Mario', 'Rossi', 'mario.rossi@esempio.it', 'admin123', 'amministratore', 0),
(6, 'Giulia', 'Bianchi', 'giulia.bianchi@esempio.it', 'test1234', 'cliente', 0),
(24, 'Luca', 'Verdi', 'luca.verdi@esempio.it', 'test1234', 'cliente', 1),
(25, 'Sara', 'Neri', 'sara.neri@esempio.it', 'test1234', 'cliente', 1),
(26, 'Marco', 'Gialli', 'marco.gialli@esempio.it', 'test1234', 'cliente', 0);

--
-- Indici per le tabelle scaricate
--

--
-- Indici per le tabelle `carrello`
--
ALTER TABLE `carrello`
  ADD PRIMARY KEY (`ID_carrello`),
  ADD KEY `fk_prodotto` (`ID_prodotto`);

--
-- Indici per le tabelle `dettagli_ordini`
--
ALTER TABLE `dettagli_ordini`
  ADD KEY `ID_ordine` (`ID_ordine`),
  ADD KEY `ID_prodotto` (`ID_prodotto`);

--
-- Indici per le tabelle `ordini`
--
ALTER TABLE `ordini`
  ADD PRIMARY KEY (`ID_ordine`),
  ADD KEY `ID_cliente` (`ID_cliente`);

--
-- Indici per le tabelle `prodotti`
--
ALTER TABLE `prodotti`
  ADD PRIMARY KEY (`ID_prodotto`);

--
-- Indici per le tabelle `utenti`
--
ALTER TABLE `utenti`
  ADD PRIMARY KEY (`ID_cliente`);

--
-- AUTO_INCREMENT per le tabelle scaricate
--

--
-- AUTO_INCREMENT per la tabella `carrello`
--
ALTER TABLE `carrello`
  MODIFY `ID_carrello` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT per la tabella `ordini`
--
ALTER TABLE `ordini`
  MODIFY `ID_ordine` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT per la tabella `prodotti`
--
ALTER TABLE `prodotti`
  MODIFY `ID_prodotto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT per la tabella `utenti`
--
ALTER TABLE `utenti`
  MODIFY `ID_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Limiti per le tabelle scaricate
--

--
-- Limiti per le tabelle `carrello`
--
ALTER TABLE `carrello`
  ADD CONSTRAINT `fk_prodotto` FOREIGN KEY (`ID_prodotto`) REFERENCES `prodotti` (`ID_prodotto`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limiti per le tabelle `dettagli_ordini`
--
ALTER TABLE `dettagli_ordini`
  ADD CONSTRAINT `dettagli_ordini_ibfk_1` FOREIGN KEY (`ID_ordine`) REFERENCES `ordini` (`ID_ordine`),
  ADD CONSTRAINT `dettagli_ordini_ibfk_2` FOREIGN KEY (`ID_prodotto`) REFERENCES `prodotti` (`ID_prodotto`);

--
-- Limiti per le tabelle `ordini`
--
ALTER TABLE `ordini`
  ADD CONSTRAINT `ordini_ibfk_1` FOREIGN KEY (`ID_cliente`) REFERENCES `utenti` (`ID_cliente`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;