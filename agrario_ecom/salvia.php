<?php
$connessione = new mysqli('localhost', 'root', '', 'agrarioecom');

session_start();

$ID_trovato=$_SESSION['ID_cliente'];
$quantità_disponibile = $_SESSION["quantità_salvia_disponibile"];
$quantità_salvia = $_POST["quantità_salvia"];
if($quantità_salvia >= 1 and $quantità_salvia <= $quantità_disponibile){

    $nome_tab = "carrello";
    $sql = "SELECT * FROM $nome_tab";       
    $result = $connessione->query($sql);
    $bool=0;
    while(($row = $result->fetch_assoc())){

        if ($row['ID_prodotto'] == '2' and $row['utente'] == $ID_trovato) {
            $bool=1;
            $quantità_carrello = $row ['quantità'] + $quantità_salvia;
            $sql = "UPDATE `carrello` SET `quantità` = '$quantità_carrello' WHERE `carrello`.`ID_prodotto` = 2;";
            $connessione -> query($sql);
            echo "Hai modificato la quantità correttamente.";
        }

       
    }
    if($bool==0){
        $sql = "INSERT INTO `carrello`(`ID_carrello`, `ID_prodotto`, `utente`, `quantità`) VALUES ('','2','$ID_trovato','$quantità_salvia')";
        $result = $connessione -> query($sql);
        echo "Hai aggiunto il prodotto la carrello.";


    }
}
else {
    echo "hai inserito una quantità errata.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="home.php"> <br> Premi qui per tornare alla pagina principale </a>
</body>
</html>
