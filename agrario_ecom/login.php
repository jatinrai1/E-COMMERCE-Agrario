<?php
// Inizializza la variabile per il controllo delle credenziali
$conn = new mysqli('localhost', 'root','','agrarioecom');
// Verifica se i dati sono stati inviati tramite il form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email_inserito = $_POST['email'];
    $password_inserito = $_POST['pass'];

    // Query per recuperare i dati dalla tabella utenti
    $cred = "utenti";
    $sql = "SELECT * FROM $cred";
    $result = $conn->query($sql);

    // Controlla se i dati corrispondono a quelli nel database
    while ($row = $result->fetch_assoc()) {
        if ($row['email'] == $email_inserito && $row['pass'] == $password_inserito) {
            session_start(); // Inizia la sessione
            $_SESSION['email'] = $email_inserito; 
            $_SESSION['pass'] = $password_inserito; 
            header("Location: home.php"); 

            exit(); // Termina l'esecuzione dello script dopo il reindirizzamento
        }
    }

}
?>