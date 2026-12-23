<?php
$conn = new mysqli('localhost', 'root','','agrarioecom');
session_start();
if (!isset($_SESSION['email'])) {
    // Se l'utente non è loggato, reindirizza alla pagina di login
    header("Location: index.php");
    exit();
}

$email_inserito = $_SESSION['email']; //  l'email dalla sessione
$password_inserito = $_SESSION['pass'];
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
            <a href="home.php">Pagina principale</a>
            <a href="magazzino.php">Magazzino</a>
            <a href="ordini_totali.php">Tutti gli ordini</a>
            <a href="richieste_amm.php">Richieste amministratore</a>
            <a href="index.php" class="logout-button">Logout</a>
        </div>

        <div class="welcome-message">
           
            <h2>Ciao, <?php
            $nome_trovato = "";
            $nome_tab = "utenti";
            $sql = "SELECT * FROM $nome_tab";
            $result = $conn->query($sql);
            while(($row = $result->fetch_assoc())){
                if ($row['email'] == $email_inserito) {
                    echo $row['nome'];
                    $nome_trovato = $row['nome'];
                }

            }


            ?>!</h2>
            <p>Benvenuto nell'area amministratore di qui puoi modificare tutte le informazione riguardanti i prodotti, vedere tutti gli ordini effettuati dai clienti e anche le richieste amministatore.</p>

   
        </div>

       



    </div>

</body>
</html>