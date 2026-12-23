<?php
$connessione = new mysqli('localhost', 'root', '', 'agrarioecom');

session_start();
$ID_trovato=$_SESSION['ID_cliente'];
$quantità_disponibile = $_SESSION["quantità_rosmarino_disponibile"];
$quantità_rosmarino = $_POST["quantità_rosmarino"];
if($quantità_rosmarino >= 1 and $quantità_rosmarino <= $quantità_disponibile){

            $nome_tab = "carrello";
            $sql = "SELECT * FROM $nome_tab";       
            $result = $connessione->query($sql);
            $bool=0;
            while(($row = $result->fetch_assoc())){

                if ($row['ID_prodotto'] == '1' and $row['utente'] == $ID_trovato) {
                    $bool=1;
                    $quantità_carrello = $row ['quantità'] + $quantità_rosmarino;
                    $sql = "UPDATE `carrello` SET `quantità` = '$quantità_carrello' WHERE `carrello`.`ID_prodotto` = 1;";
                    $connessione -> query($sql);
                    echo "Hai modificato la quantità correttamente.";
                }   
            }
            if($bool==0){
                $sql = "INSERT INTO `carrello`(`ID_carrello`, `ID_prodotto`, `utente`, `quantità`) VALUES ('','1','$ID_trovato','$quantità_rosmarino')";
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

