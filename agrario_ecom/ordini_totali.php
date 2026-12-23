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

// Gestione dell'aggiornamento dello stato dell'ordine
if ($_SERVER['REQUEST_METHOD'] === 'POST' and isset($_POST['id_ordine'], $_POST['stato_ordine'])) {
    $id_ordine = $_POST['id_ordine'];
    $stato_ordine = $_POST['stato_ordine'];
    
    if($stato_ordine == 'in lavorazione' or $stato_ordine == 'spedito'){
        $sql = "UPDATE ordini SET stato_ordine = '$stato_ordine', controllo_consegna = 0 WHERE ID_ordine = $id_ordine";
    }
    else{
        $sql = "UPDATE ordini SET stato_ordine = '$stato_ordine', controllo_consegna = 1 WHERE ID_ordine = $id_ordine";
    }

    if ($conn->query($sql) === FALSE) {
        echo "<p style='color: red;'>Errore nell'aggiornamento dello stato ordine: " . $conn->error . "</p>";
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
            <a href="home.php">Pagina Principale </a>
            <a href="magazzino.php">Magazzino</a>
            <a href="area_amm.php">Area amministatore</a>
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
            <p>Benvenuto nella sezione ordini, qui vedrai tutti gli ordini effettuati dagli utenti e modificare lo stato di essi.</p>

            <table border="1" style="border-collapse: collapse; width: 100%;">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Cognome</th>
                        <th>Indirizzo</th>
                        <th>Telefono</th>
                        <th>Prodotto</th>
                        <th>Quantità</th>  
                        <th>Stato ordine</th>  
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM ordini WHERE controllo_consegna = 0";
                    $result = $conn->query($sql);

                    while (($row = $result->fetch_assoc())) {

                        echo '<tr>';
                        
                        $sql = "SELECT * FROM utenti";
                        $result1 = $conn -> query($sql);

                        while (($row1 = $result1-> fetch_assoc())){
                            if($row1['ID_cliente'] == $row['ID_cliente']){
                                echo '<td>' . $row1['nome'] . '</td>';
                                echo '<td>' . $row1['cognome'] . '</td>';
                            }
                        } 

                        echo '<td>' . $row['indirizzo'] . '</td>';
                        echo '<td>' . $row['telefono'] . '</td>';

                        $sql = "SELECT * FROM prodotti";
                        $result2 = $conn -> query($sql);
                        while (($row2 = $result2-> fetch_assoc())){
                            if($row2['ID_prodotto'] == $row['ID_prodotto']){
                                echo '<td>' . $row2['nome'] . '</td>';
                            }
                        } 

                        echo '<td>' . $row['quantità'] . '</td>';
                        echo '<td>';
                        echo '<form method="POST" style="margin: 0;">';
                        echo '<input type="hidden" name="id_ordine" value="' . $row['ID_ordine'] . '">';
                        echo '<select name="stato_ordine" onchange="this.form.submit()">';
                        echo '<option value="in lavorazione"' . ($row['stato_ordine'] === 'in lavorazione' ? ' selected' : '') . '>In lavorazione</option>';
                        echo '<option value="spedito"' . ($row['stato_ordine'] === 'spedito' ? ' selected' : '') . '>Spedito</option>';
                        echo '<option value="consegnato"' . ($row['stato_ordine'] === 'consegnato' ? ' selected' : '') . '>Consegnato</option>';
                        echo '</select>';
                        echo '</form>';
                        echo '</td>';
                        echo '</tr>';
                    }
                    ?>

                    
                </tbody>
            </table>

            <h1> Qui di seguito trovi gli ordini gia consegnati:</h1>

            <table border="1" style="border-collapse: collapse; width: 100%;">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Cognome</th>
                        <th>Indirizzo</th>
                        <th>Telefono</th>
                        <th>Prodotto</th>
                        <th>Quantità</th>  
                        <th>Stato ordine</th>  
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM ordini WHERE controllo_consegna = 1";
                    $result = $conn->query($sql);

                    while (($row = $result->fetch_assoc())) {

                        echo '<tr>';
                        
                        $sql = "SELECT * FROM utenti";
                        $result1 = $conn -> query($sql);

                        while (($row1 = $result1-> fetch_assoc())){
                            if($row1['ID_cliente'] == $row['ID_cliente']){
                                echo '<td>' . $row1['nome'] . '</td>';
                                echo '<td>' . $row1['cognome'] . '</td>';
                            }
                        } 

                        echo '<td>' . $row['indirizzo'] . '</td>';
                        echo '<td>' . $row['telefono'] . '</td>';

                        $sql = "SELECT * FROM prodotti";
                        $result2 = $conn -> query($sql);
                        while (($row2 = $result2-> fetch_assoc())){
                            if($row2['ID_prodotto'] == $row['ID_prodotto']){
                                echo '<td>' . $row2['nome'] . '</td>';
                            }
                        } 

                        echo '<td>' . $row['quantità'] . '</td>';
                        echo '<td>';
                        echo '<form method="POST" style="margin: 0;">';
                        echo '<input type="hidden" name="id_ordine" value="' . $row['ID_ordine'] . '">';
                        echo '<select name="stato_ordine" onchange="this.form.submit()">';
                        echo '<option value="in lavorazione"' . ($row['stato_ordine'] === 'in lavorazione' ? ' selected' : '') . '>In lavorazione</option>';
                        echo '<option value="spedito"' . ($row['stato_ordine'] === 'spedito' ? ' selected' : '') . '>Spedito</option>';
                        echo '<option value="consegnato"' . ($row['stato_ordine'] === 'consegnato' ? ' selected' : '') . '>Consegnato</option>';
                        echo '</select>';
                        echo '</form>';
                        echo '</td>';
                        echo '</tr>';
                    }
                    ?>

                    
                </tbody>
            </table>
        
        </div>
    </div>
</body>
</html>