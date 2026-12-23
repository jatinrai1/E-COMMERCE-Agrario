<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrazione</title>
    <link rel="stylesheet" href="style_registrazione.css">
</head>
<body>
    <div class="container">
        <div class="banner">
            <img src="img/logo.jpg" alt="Logo AgrarioEcom">
            <h1>AgrarioEcom</h1>
        </div>
        <h2>Registrati</h2>
        <form action="post_credenziali.php" method="post" autocomplete="off">
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" placeholder="Digitare nome" required>

            <label for="cognome">Cognome</label>
            <input type="text" id="cognome" name="cognome" placeholder="Digitare cognome" required>

            <label for="email">Email</label>
            <input type="text" id="email" name="email" placeholder="Digitare email" required>

            <label for="pass">Password</label>
            <input type="password" id="pass" name="pass" placeholder="Inserisci la tua password" required style="width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border: 1px solid #cfd8dc;
    border-radius: 5px;
    font-size: 1em;
    transition: all 0.3s ease;">


            <label for="tipo_utente">Tipo utente</label>
            <select name="tipo_utente" id="tipo_utente" required>
                <option value="cliente">Cliente</option>
                <option value="amministratore">Amministratore</option>
            </select>

            <input type="submit" value="Registrati">
            

        </form>
        <div class="login-button">
            <a href="index.php" class="btn-login">Login</a>
            
        </div>
    </div>
</body>
</html>
