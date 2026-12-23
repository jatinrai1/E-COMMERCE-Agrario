
<?php

$connessione = new mysqli('localhost', 'root','','agrarioecom');
if($connessione->connect_error){
    die('Connessione fallita: '.$connessione->connect_error);
}

$nome = $_POST['nome'];
$cognome = $_POST['cognome'];
$email = $_POST['email'];
$pass = $_POST['pass'];
$tipo_utente = $_POST['tipo_utente'];

$controllo = "0";

$sql = "SELECT email FROM utenti";
$result = $connessione -> query($sql);
while ($row = $result -> fetch_assoc())
{
    if ($email == $row['email']) {
        $controllo = "1";
        header("Location: index.php?errore=email_associato");
        exit(); 
    }

}

if($controllo == 0 and $tipo_utente == 'amministratore'){
    $sql="INSERT INTO utenti (nome,cognome, email, pass, tipo_utente, richiesta_amministratore) VALUES ('$nome','$cognome', '$email', '$pass', 'cliente' , '1')";
    $connessione->query($sql);
    header("Location: index.php");
}

if ($controllo == 0 and $tipo_utente == 'cliente'){
    $sql="INSERT INTO utenti (nome,cognome, email, pass, tipo_utente, richiesta_amministratore) VALUES ('$nome','$cognome', '$email', '$pass', '$tipo_utente' , '0')";
    $connessione->query($sql);
    header("Location: index.php");
    }

?>