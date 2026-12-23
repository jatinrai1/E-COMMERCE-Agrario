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
            <?php
                  $tipo_utente = "";
                  $nome_tab = "utenti";
                  $sql = "SELECT * FROM $nome_tab";
                  $result = $conn->query($sql);
                  while(($row = $result->fetch_assoc())){
                      if ($row['email'] == $email_inserito and $row['tipo_utente'] == 'amministratore') {
                        echo '<form method="POST" style="margin: 0;" action = "area_amm.php"> 
                            <input type="hidden"> 
                            <button type="submit" value="1" class="aggiungi-carrello">Area amministratore</button> 
                            </form> </td>';
                      }
      
                  }
            ?>
            <a href="profilo.php">Il mio Profilo</a>
            <a href="ordini_effettuati.php">I miei Ordini</a>
            <a href="carrello.php">Carrello </a>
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

            $ID_trovato = "";
            $nome_tab = "utenti";
            $sql = "SELECT * FROM $nome_tab";
            $result = $conn -> query($sql);
            while (($row = $result -> fetch_assoc()))
            {
                if ($row['email'] == $email_inserito) {
                    $ID_trovato = $row["ID_cliente"];
                    $_SESSION["ID_cliente"] = $row["ID_cliente"];
                }
            }


            ?>!</h2>
            <p>Benvenuto nella tua area personale. Da qui puoi gestire il tuo profilo, vedere i tuoi ordini e molto altro.</p>
        </div>

        <h3 class="centro">I nostri prodotti disponibili</h3>

        <div class="prodotti">
            <div class="box_prodotti">
                <img src="img/rosmarino.jpg" alt="Rosmarino" class="img_prodotti">
                <p class="nome_prodotti">Rosmarino</p>
                <form action="rosmarino.php" method="post" autocomplete="off"> 
                <?php    
                    $nome_tab = "prodotti";
                    $sql = "SELECT * FROM $nome_tab";
                    $result = $conn->query($sql);
                    while(($row = $result->fetch_assoc())){
                        if ($row['nome'] == "rosmarino") {
                            echo '<span style="font-size: 12px;">Quantità disponibile: ' . $row['quantità'] . '</span>'.'<br>'; 
                            echo '<span style="font-size: 17px;">'. $row['prezzo'] . "€" .'</span>'; 
                            $_SESSION['quantità_rosmarino_disponibile'] = $row['quantità'];
                        }
                    }
                ?><br>
                    <input type = "text" id = "quantità_rosmarino" name = "quantità_rosmarino" placeholder="Inserire la quantità" class="casellacss">
                    <input type = "submit" class = "aggiungi-carrello" value = "Aggiungi"> 
                </form>
        </div>
        
            <div class="box_prodotti">
                <img src="img/salvia.jpg" alt="Salvia" class="img_prodotti">
                <p class="nome_prodotti">Salvia</p>
                <form action="salvia.php" method="post" autocomplete="off">
                <?php    
                    $nome_tab = "prodotti";
                    $sql = "SELECT * FROM $nome_tab";
                    $result = $conn->query($sql);
                    while(($row = $result->fetch_assoc())){
                        if ($row['nome'] == "salvia") {
                            echo '<span style="font-size: 12px;">Quantità disponibile: ' . $row['quantità'] . '</span>'. '<br>'; 
                            echo '<span style="font-size: 17px;">'. $row['prezzo'] . "€" .'</span>'; 
                            $_SESSION['quantità_salvia_disponibile'] = $row['quantità'];
                        }
                    }
                ?><br>
                    <input type = "text" id = "quantità_salvia" name = "quantità_salvia" placeholder="Inserire la quantità" class="casellacss">
                    <input type = "submit" class = "aggiungi-carrello" value = "Aggiungi"> 
                </form>
            </div>

            <div class="box_prodotti">
                <img src="img/menta.jpg" alt="Menta" class="img_prodotti">
                <p class="nome_prodotti">Menta</p>
                <form action="menta.php" method="post" autocomplete="off">
                <?php    
                    $nome_tab = "prodotti";
                    $sql = "SELECT * FROM $nome_tab";
                    $result = $conn->query($sql);
                    while(($row = $result->fetch_assoc())){
                        if ($row['nome'] == "menta") {
                            echo '<span style="font-size: 12px;">Quantità disponibile: ' . $row['quantità'] . '</span>'. '<br>';
                            
                            $_SESSION['quantità_menta_disponibile'] = $row['quantità'];echo '<span style="font-size: 17px;">'. $row['prezzo'] . "€" .'</span>';  
                        }
                    }
                ?><br>
                    <input type = "text" id = "quantità_menta" name = "quantità_menta" placeholder="Inserire la quantità" class="casellacss">
                    <input type = "submit" class = "aggiungi-carrello" value = "Aggiungi"> 
                </form> 
            </div>

            <div class="box_prodotti">
                <img src="img/basilico.jpg" alt="basilico" class="img_prodotti">
                <p class="nome_prodotti">Basilico</p>
                <form action="basilico.php" method="post" autocomplete="off">
                <?php    
                    $nome_tab = "prodotti";
                    $sql = "SELECT * FROM $nome_tab";
                    $result = $conn->query($sql);
                    while(($row = $result->fetch_assoc())){
                        if ($row['nome'] == "basilico") {
                            echo '<span style="font-size: 12px;">Quantità disponibile: ' . $row['quantità'] . '</span>'. '<br>'; 
                            echo '<span style="font-size: 17px;">'. $row['prezzo'] . "€" .'</span>'; 
                            $_SESSION['quantità_basilico_disponibile'] = $row['quantità'];
                        }
                    }
                ?><br>
                    <input type = "text" id = "quantità_basilico" name = "quantità_basilico" placeholder="Inserire la quantità" class="casellacss">
                    <input type = "submit" class = "aggiungi-carrello" value = "Aggiungi"> 
                    
                </form>
            </div>
        </div>



    </div>

</body>
</html>