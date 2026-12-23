<?php
$connessione = new mysqli('localhost', 'root','','agrarioecom');
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$email_inserito = $_SESSION['email'];
$password_inserito = $_SESSION['pass'];

$telefono = $_POST["telefono"];
$indirizzo = $_POST["indirizzo"];

$ID_cliente = $_SESSION["ID_cliente"];
$stato_ordine = "in lavorazione";

// Rimuovi eventuali spazi o caratteri non numerici
$telefono_sanitizzato = preg_replace('/\D/', '', $telefono);

// Controlla la lunghezza
$lunghezza_telefono = strlen($telefono_sanitizzato);

if($lunghezza_telefono <= 8 or $lunghezza_telefono>= 12)
{
    header("Location: richiesta_dati_ordine.php?errore=1");
}

else{
$sql = "SELECT ID_prodotto, quantità FROM carrello WHERE carrello.utente = $ID_cliente;";
$result = $connessione->query($sql);





while (($row = $result->fetch_assoc())) {
    $sql="INSERT INTO ordini (ID_ordine, ID_cliente, data, stato_ordine, telefono, indirizzo, ID_prodotto, quantità, controllo_consegna) VALUES ('','$ID_cliente',NOW(), '$stato_ordine', '$telefono','$indirizzo','$row[ID_prodotto]','$row[quantità]','0')";
    $connessione->query($sql); 

    $sql = "UPDATE prodotti SET quantità = quantità - {$row['quantità']} WHERE ID_prodotto = {$row['ID_prodotto']};";
    
    $connessione->query($sql); 

    $sql = "DELETE FROM carrello where utente = $ID_cliente";
    $connessione ->query($sql);
}
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrello</title>
    <link rel="stylesheet" href="style_home.css">
</head>
<body>

    <div class="header">
        <h1>BENVENUTO</h1>
    </div>

    <div class="container">
        <div class="menu">
            <a href="profilo.php">Il mio Profilo</a>
            <a href="ordini_effettuati.php">I miei Ordini</a>
            <a href="home.php">Pagina principale </a>
            <a href="index.php" class="logout-button">Logout</a>
        </div>

        <div class="welcome-message">
        
        </div>
    </div>


</body>
</html>
