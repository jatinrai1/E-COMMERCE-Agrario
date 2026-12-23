<?php
$connessione = new mysqli('localhost', 'root', '', 'agrarioecom');
if ($connessione->connect_error) {
    die('Connessione fallita: ' . $connessione->connect_error);
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagina di Accesso</title>
    <link rel="stylesheet" href="style_index.css">
</head>
<body>

    
    <div class="container">
        <div class="banner">
            <img src="img/logo.jpg" alt="Logo AgrarioEcom">
            <h1>AgrarioEcom</h1>
        </div>
        <h2>Accedi</h2>
        <?php
            if (isset($_GET['errore']) && $_GET['errore'] == 'email_associato') {
            echo "<p style='color: red;'>L'indirizzo email inserito è già associato ad un altro account.</p>";
            }
        ?>
        <form action="login.php" method="post" autocomplete="off">
            <label for="email">Email</label>
            <input type="text" id="email" name="email" placeholder="Inserisci la tua email" required>

            <label for="pass">Password</label>
            <input type="password" id="pass" name="pass" placeholder="Inserisci la tua password" required>

            <input type="submit" value="Login">
        </form>
        <a href="registrazione.php"><button type="button" class="register-button">Registrati!</button></a>
    </div>
</body>
</html>
