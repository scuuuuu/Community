<?php
//avvia o riprende la sessione per poter salvare l'utente dopo l'autenticazione
session_start();
//conterrà il messaggio di errore da mostrare in caso di credenziali errate o problemi db
$errore="";

//gestisce l'invio delle credenziali solo tramite post
if($_SERVER["REQUEST_METHOD"]==="POST"){
    //ripulisce gli spazi esterni dallo username; la password non va trimmata per non alterarla
    $username=trim($_POST["username"]??"");
    $password=$_POST["password"]??"";

    try{
        //connessione pdo verso il servizio mysql definito in docker compose
        $pdo=new PDO(
            "mysql:host=db;dbname=communitydb;charset=utf8mb4",
            getenv("DB_USER"),
            getenv("DB_PASSWORD")
        );
        //fa lanciare eccezioni in caso di errori sql o di connessione
        $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

        //prepared statement per evitare sql injection sul nome utente
        $stmt=$pdo->prepare("SELECT IdUtente, Username, PasswordHash FROM UTENTE WHERE Username = ?");
        $stmt->execute([$username]);
        $utente=$stmt->fetch(PDO::FETCH_ASSOC);

        //verifica la password contro l'hash salvato e rigenera l'id di sessione contro session fixation
        if($utente&&password_verify($password,$utente["PasswordHash"])){
            session_regenerate_id(true);
            //salva username e id tipizzato in sessione per i controlli di accesso e proprietà
            $_SESSION["utente"]=$utente["Username"];
            $_SESSION["id_utente"]=(int)$utente["IdUtente"];
            //redirect dopo post per evitare reinvii del form al refresh
            header("Location: index.php");
            exit;
        }
        //messaggio generico per non esporre dettagli sull'esistenza dell'account
        $errore="nome utente o password non validi";
    }catch(PDOException $e){
        //nasconde i dettagli tecnici del database all'utente finale
        $errore="errore database.";
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style_index.css">
    <title>login - ac milan community</title>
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
            <h2>accedi alla community</h2>
            <!-- mostra l'eventuale errore di autenticazione escapando l'output per xss -->
            <?php if($errore!==""):?>
                <p><?=htmlspecialchars($errore)?></p>
            <?php endif;?>
            <!-- invio post verso la stessa pagina per validare le credenziali -->
            <form method="post" action="login.php">
                <label>nome utente</label>
                <input type="text" name="username" required>
                <label>password</label>
                <input type="password" name="password" required>
                <input type="submit" value="login">
            </form>
            <p>non hai ancora un account? <a href="register.php">registrati qui</a></p>
        </div>
    </div>
</body>
</html>
