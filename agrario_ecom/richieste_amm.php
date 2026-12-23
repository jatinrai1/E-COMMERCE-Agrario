<?php
$conn = new mysqli('localhost', 'root','','agrarioecom');
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$email_inserito = $_SESSION['email']; 
$password_inserito = $_SESSION['pass'];

// Gestione del pulsante "Accetta"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accept'])) {
    $id_utente = $_POST['id_utente']; 

    $sql = "UPDATE utenti SET tipo_utente = 'amministratore', richiesta_amministratore = 0 WHERE ID_cliente = $id_utente";
    $conn->query($sql);
}

// Gestione del pulsante "Rifiuta"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reject'])) {
    $id_utente = $_POST['id_utente'];

    $sql = "UPDATE utenti SET tipo_utente = 'cliente', richiesta_amministratore = 0 WHERE ID_cliente = $id_utente";
    $conn->query($sql);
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

            <a href = "home.php">Pagina principale</a>
            <a href="magazzino.php">Magazzino</a>
            <a href="ordini_totali.php">Tutti gli ordini</a>
            <a href="area_amm.php">Area amministratore</a>
            <a href="index.php" class="logout-button">Logout</a>
        </div>

        <div class="welcome-message">
           
            <h2>Ciao, <?php
            $nome_trovato = "";
            $nome_tab = "utenti";
            $sql = "SELECT * FROM $nome_tab";
            $result = $conn->query($sql);
            while(($row = $result->fetch_assoc())) {
                if ($row['email'] == $email_inserito) {
                    echo $row['nome'];
                    $nome_trovato = $row['nome'];
                }
            }
            ?>!</h2>

            <table border="1" style="border-collapse: collapse; width: 100%;">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Cognome</th>
                        <th>Email</th>
                        <th>Accetta</th>
                        <th>Rifiuta</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM utenti WHERE richiesta_amministratore = 1";
                    $result = $conn->query($sql);

                    while (($row = $result->fetch_assoc())) {
                        echo '<tr>';
                        echo '<td>' . $row['nome'] . '</td>';
                        echo '<td>' . $row['cognome'] . '</td>';
                        echo '<td>' . $row['email'] . '</td>';
                        echo '<td> <form method="POST" style="margin: 0;"> <input type="hidden" name="id_utente" value="' . intval($row['ID_cliente']) . '"> 
                        <button type="submit" name="accept">Accetta</button> </form> </td>';
                        echo '<td> <form method="POST" style="margin: 0;"> <input type="hidden" name="id_utente" value="' . intval($row['ID_cliente']) . '"> 
                        <button type="submit" name="reject">Rifiuta</button> </form> </td>';
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
