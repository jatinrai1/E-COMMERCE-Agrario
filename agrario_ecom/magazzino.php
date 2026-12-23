<?php
$conn = new mysqli('localhost', 'root','','agrarioecom');
session_start();

if ($conn->connect_error) {
    die("Connessione fallita: " . $conn->connect_error);
}

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$email_inserito = $_SESSION['email'];
$password_inserito = $_SESSION['pass'];

// Aggiorna i prodotti se è stato inviato il modulo
if ($_SERVER['REQUEST_METHOD'] === 'POST' and isset($_POST['update_product'])) {
    $id_prodotto = $_POST['id'];
    $descrizione = $conn->real_escape_string($_POST['descrizione']);
    $quantita = intval($_POST['quantita']);
    $prezzo = floatval($_POST['prezzo']);

    $sql = "UPDATE prodotti SET descrizione='$descrizione', quantità=$quantita, prezzo=$prezzo WHERE ID_prodotto=$id_prodotto";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Prodotto aggiornato con successo!');</script>";
    } else {
        echo "<script>alert('Errore durante l\'aggiornamento del prodotto: {$conn->error}');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Cliente</title>
    <link rel="stylesheet" href="style_home.css">
</head>
<body>
    <div class="header">
        <h1>BENVENUTO</h1>
    </div>

    <div class="container">
        <div class="menu">
            <?php
            $sql = "SELECT * FROM utenti WHERE email='$email_inserito' AND tipo_utente='amministratore'";
            $result = $conn->query($sql);
            
            ?>

            <a href="home.php">Pagina principale</a>
            <a href="area_amm.php">Area Amministratore</a>
            <a href="ordini_totali.php">Tutti gli ordini</a>
            <a href="richieste_amm.php">Richieste amministratore</a>
            <a href="index.php" class="logout-button">Logout</a>
        </div>

        <div class="welcome-message">
            <h2>Ciao, <?php
            $sql = "SELECT nome FROM utenti WHERE email='$email_inserito'";
            $result = $conn->query($sql);
            if ($row = $result->fetch_assoc()) {
                echo $row['nome'];
            }

            ?>!</h2>
            
            <p>Benvenuto nel magazzino, da qui puoi modificare le informazioni sui prodotti.</p>

            <form method="POST" action="">
            <table border="1" style="border-collapse: collapse; width: 100%;">
            <thead>
            <tr>
                <th>Nome</th>
                <th>Descrizione</th>
                <th>Quantità</th>
                <th>Prezzo</th>
                <th>Aggiorna</th>
            </tr>
            </thead>
            <tbody>

            <?php
            $sql = "SELECT * FROM prodotti";
            $result = $conn->query($sql);

            while ($row = $result->fetch_assoc()) {
                echo '<tr>';
                echo '<form method="POST" action="">'; 
                echo '<td>' . $row['nome'] . '</td>';
                echo '<td><textarea name="descrizione" rows="5" style="width: 100%;" required>' . $row['descrizione'] . '</textarea></td>';
                echo '<td><input type="number" name="quantita" value="' . intval($row['quantità']) . '" required></td>';
                echo '<td><input type="number" step="0.01" name="prezzo" value="' . floatval($row['prezzo']) . '" required></td>';
                echo '<td>';
                echo '<input type="hidden" name="id" value="' . intval($row['ID_prodotto']) . '">';
                echo '<button type="submit" name="update_product">Aggiorna</button>';
                echo '</td>';
                echo '</form>'; 
                echo '</tr>';
            }
            ?>
        </tbody>
        </table>
        </form>

        </div>
    </div>
</body>
</html>
