<?php
$conn = new mysqli('localhost', 'root','','agrarioecom');

//diminuire la quantita disponibile nel magazzino







?>
<?php
$conn = new mysqli('localhost', 'root','','agrarioecom');
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$email_inserito = $_SESSION['email'];
$password_inserito = $_SESSION['pass'];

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
            <a href="carrello.php"> Carrello </a>
            <a href="index.php" class="logout-button">Logout</a>
        </div>

        <?php
    // Controlla se è stato passato un errore nell'URL
    if (isset($_GET['errore']) && $_GET['errore'] == 1) {
        echo "<p style='color: red;'>Errore: il numero deve essere tra 9 e 11 cifre.</p>";
    }
    ?>

        <div class="welcome-message">
        <form action="ordini.php" method="post" autocomplete="off">
            <label for="indrizzo">Indirizzo</label>
            <input type="text" id="indirizzo" name="indirizzo" placeholder="Inserisci il tuo indirizzo" required>

            <label for="telefono">Telefono</label>
            <input type="text" id="telefono" name="telefono" placeholder="Inserisci il tuo numero di telefono" required>

            <input type="submit" value="Ordina" class="aggiungi-carrello">
        </form>
        </div>
    </div>


</body>
</html>
