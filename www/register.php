<?php
//avvia o riprende la sessione per gestire lo stato dell'utente
session_start();
//messaggi di feedback per html
$errore="";
$successo="";

//elabora la registrazione solo su invio post
if($_SERVER["REQUEST_METHOD"]==="POST"){
    //rimuove gli spazi esterni dallo username; la password resta invariata
    $username=trim($_POST["username"]??"");
    $password=$_POST["password"]??"";

    //validazione minima dei campi obbligatori
    if($username===""||$password===""){
        $errore="inserisci nome utente e password";
    }else{
        try{
            //apre la connessione pdo verso il servizio mysql di docker
            $pdo=new PDO(
                "mysql:host=db;dbname=communitydb;charset=utf8mb4",
                getenv("DB_USER"),
                getenv("DB_PASSWORD")
            );
            //attiva le eccezioni così gli errori sql finiscono nel catch
            $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

            //controlla se lo username è già presente per evitare duplicati
            $check=$pdo->prepare("SELECT IdUtente FROM UTENTE WHERE Username = ?");
            $check->execute([$username]);

            if($check->fetch()){
                //corretto il testo troncato rispetto all'originale
                $errore="questo nome utente è già in uso";
            }else{
                //genera l'hash sicuro della password (mai salvarla in chiaro)
                $hash=password_hash($password,PASSWORD_DEFAULT);

                //inserisce il nuovo account con prepared statement
                $ins=$pdo->prepare("INSERT INTO UTENTE (Username, PasswordHash) VALUES (?, ?)");
                $ins->execute([$username,$hash]);

                $successo="registrazione completata! ora puoi effettuare il login";
            }
        }catch(PDOException $e){
            $errore="errore database.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style_index.css">
    <title>registrazione - ac milan community</title>
</head>
<body>
    <header>
        <h1>ac milan - archivio storico</h1>
        <nav class="menu">
            <ul>
                <li><a href="index.php">home</a></li>
                <li><a href="login.php">login</a></li>
                <li><a href="register.php">registrati</a></li>
            </ul>
        </nav>
    </header>

    <div class="table-container">
        <div class="card">
            <h2>registrati alla community</h2>

            <!-- mostra l'eventuale errore di validazione, duplicato o database -->
            <?php if($errore!==""):?>
                <p><?=htmlspecialchars($errore)?></p>
            <?php endif;?>

            <!-- mostra il messaggio di conferma con link rapido al login -->
            <?php if($successo!==""):?>
                <p><?=htmlspecialchars($successo)?> <a href="login.php">vai al login</a></p>
            <?php endif;?>

            <!-- invio post verso la stessa pagina per creare l'account -->
            <form method="post" action="register.php">
                <label>nome utente</label>
                <input type="text" name="username" required>

                <label>password</label>
                <input type="password" name="password" required>

                <input type="submit" value="registrati">
            </form>

            <p>hai già un account? <a href="login.php">accedi qui</a></p>
        </div>
    </div>
</body>
</html>
