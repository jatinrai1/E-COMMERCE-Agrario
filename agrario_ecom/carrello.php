<?php
$conn = new mysqli('localhost', 'root','','agrarioecom');
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$email_inserito = $_SESSION['email'];
$password_inserito = $_SESSION['pass'];

// Gestione eliminazione prodotto
if (isset($_POST['delete'])) {
    $id_prodotto = $_POST['id_prodotto'];
    $sql_delete = "DELETE FROM carrello WHERE ID_prodotto = ? AND utente = ?";
    $stmt = $conn->prepare($sql_delete);
    $stmt->bind_param("ii", $id_prodotto, $_SESSION['ID_cliente']);
    $stmt->execute();
    $stmt->close();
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
            <h2>Ciao, <?php
            $nome_trovato = "";
            $cred = "utenti";
            $sql = "SELECT * FROM $cred";
            $result = $conn->query($sql);
            while(($row = $result->fetch_assoc())){
                if ($row['email'] == $email_inserito) {
                    echo $row['nome'];
                    $nome_trovato = $row['nome'];
                }
            }
            ?>!</h2>
            <p>Benvenuto nel tuo carrello. Da qui puoi visualizzare i prodotti presenti nel carrello ed effettuare eventuali ordini.</p>

            <?php 
                $ID_cliente = $_SESSION["ID_cliente"];
                $sql = "SELECT carrello.ID_prodotto, carrello.utente, carrello.quantità, prodotti.nome, prodotti.prezzo 
                        FROM carrello 
                        INNER JOIN prodotti ON carrello.ID_prodotto = prodotti.ID_prodotto 
                        WHERE carrello.utente = $ID_cliente;";
                $result = $conn->query($sql);

                $totale = 0;

                echo '<table border="1" style="border-collapse: collapse; width: 100%;">';
                echo '<thead>';
                echo '<tr>';
                echo '<th>Nome</th>';
                echo '<th>Quantità</th>';
                echo '<th>Prezzo</th>';
                echo '<th>Elimina</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';

                while (($row = $result->fetch_assoc())) {
                    $totale += $row['prezzo'] * $row['quantità'];
                    echo '<tr>';
                    echo '<td>' . $row['nome'] . '</td>';
                    echo '<td>' . $row['quantità']. '</td>';
                    echo '<td>' . $row['prezzo'] * $row['quantità'] . '€</td>';
                    echo '<td> <form method="POST" style="margin: 0;"> <input type="hidden" name="id_prodotto" value="' . $row['ID_prodotto'] . '"> 
                    <button type="submit" name="delete" value="1">Elimina</button> </form> </td>';
                    echo '</tr>';
                }

                echo '</tbody>';
                echo '</table>';

                echo '<h3>Prezzo totale: ' . $totale . '€</h3>';

                if ($totale > 0) {
                    echo '<form method="POST" action="richiesta_dati_ordine.php">';
                    echo '<button type="submit" class="aggiungi-carrello">Ordina</button>';
                    echo '</form>';
                }
            ?>
        </div>
    </div>

</body>
</html>
