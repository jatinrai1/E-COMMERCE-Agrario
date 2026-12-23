<?php
$connessione = new mysqli('localhost', 'root','','agrarioecom');
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$email_inserito = $_SESSION['email'];
$password_inserito = $_SESSION['pass'];

$ID_cliente = $_SESSION["ID_cliente"];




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
            <a href="home.php">Pagina principale</a>
            <a href="carrello.php">Carrello </a>
            <a href="index.php" class="logout-button">Logout</a>
        </div>

        <div class="welcome-message">
           
            <h2>Ciao, <?php
            $nome_trovato = "";
            $nome_tab = "utenti";
            $sql = "SELECT * FROM $nome_tab";
            $result = $connessione->query($sql);
            while(($row = $result->fetch_assoc())){
                if ($row['email'] == $email_inserito) {
                    echo $row['nome'];
                    $nome_trovato = $row['nome'];
                }

            }
            ?>!</h2>
            <p>Benvenuto, da qui puoi vedere tutti i tuoi ordini effettuati.</p>

            <?php    
            
                $sql = "SELECT ordini.data, prodotti.nome,ordini.stato_ordine, ordini.quantità,ordini.ID_prodotto, prodotti.prezzo
                        FROM ordini 
                        INNER JOIN prodotti ON ordini.ID_prodotto = prodotti.ID_prodotto 
                        WHERE ordini.ID_cliente = $ID_cliente and controllo_consegna=0;";
                $result = $connessione -> query($sql);

                echo '<table border="1" style="border-collapse: collapse; width: 100%;">';
                echo '<thead>';
                echo '<tr>';
                echo '<th>Data</th>';
                echo '<th>Nome</th>';
                echo '<th>Quantità</th>';
                echo '<th>Stato</th>';
                echo '<th>Prezzo</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';
                
                while (($row = $result->fetch_assoc())) {
                    $data_storta = $row['data'];
                    $data_giusta = date("d-m-Y", strtotime($data_storta));
                    
                    echo '<tr>';
                    echo '<td>' . $data_giusta . '</td>';
                    echo '<td>' . $row['nome'] . '</td>';
                    echo '<td>' . $row['quantità'] . '</td>';
                    echo '<td>' . $row['stato_ordine'] . '</td>';
                    echo '<td>' . htmlspecialchars($row['prezzo'] * $row['quantità']) . '€</td>';
                    echo '</tr>';
                }
                
                echo '</tbody>';
                echo '</table>';
            ?>
        </div>
    </div>


</body>
</html>
