<?php
//include l'helper di autenticazione e assicura che la sessione sia avviata
require_once "auth.php";
//blocca l'accesso anonimo: se l'utente non è loggato reindirizza a login.php
richiediLogin();

//recupera l'id dalla sessione e non dal form così nessuno può assegnare record ad altri
$idUtente=(int)$_SESSION["id_utente"];
$errore="";

//elabora l'inserimento solo quando il form viene inviato via post
if($_SERVER["REQUEST_METHOD"]==="POST"){
    //campo nascosto usato per capire quale dei tre form è stato inviato
    $tipoForm=$_POST["form_tipo"]??"";

    try{
        //apre la connessione pdo verso il container mysql usando le variabili d'ambiente
        $pdo=new PDO(
            "mysql:host=db;dbname=communitydb;charset=utf8mb4",
            getenv("DB_USER"),
            getenv("DB_PASSWORD")
        );
        //attiva le eccezioni così gli errori sql vengono intercettati dal catch
        $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

        //gestisce l'inserimento di un giocatore con prepared statement e cast numerici
        if($tipoForm==="giocatore"){
            $sql="INSERT INTO GIOCATORE (Nome, Ruolo, NumeroMaglia, AnnoArrivo, IdUtente) VALUES (?, ?, ?, ?, ?)";
            $pdo->prepare($sql)->execute([
                trim($_POST["nome"]??""),
                trim($_POST["ruolo"]??""),
                (int)($_POST["maglia"]??0),
                (int)($_POST["anno"]??0),
                $idUtente
            ]);
            //redirect dopo post per evitare inserimenti duplicati se si ricarica la pagina
            header("Location: index.php?registrato=1");
            exit;
        }
        //gestisce l'inserimento di un allenatore associato all'utente corrente
        if($tipoForm==="allenatore"){
            $sql="INSERT INTO ALLENATORE (Nome, AnniPeriodo, TrofeiVinti, IdUtente) VALUES (?, ?, ?, ?)";
            $pdo->prepare($sql)->execute([
                trim($_POST["nome_allenatore"]??""),
                trim($_POST["periodo"]??""),
                (int)($_POST["trofei_vinti"]??0),
                $idUtente
            ]);
            header("Location: index.php?registrato=1");
            exit;
        }
        //gestisce l'inserimento di un trofeo nella bacheca storica
        if($tipoForm==="trofeo"){
            $sql="INSERT INTO TROFEO (NomeTrofeo, AnnoVinto, Competizione, IdUtente) VALUES (?, ?, ?, ?)";
            $pdo->prepare($sql)->execute([
                trim($_POST["nome_trofeo"]??""),
                (int)($_POST["anno_vinto"]??0),
                trim($_POST["competizione"]??""),
                $idUtente
            ]);
            header("Location: index.php?registrato=1");
            exit;
        }
    }catch(PDOException $e){
        //evita di mostrare dettagli interni del db all'utente finale
        $errore="errore durante l'inserimento nel database.";
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style_index.css">
    <title>aggiungi - ac milan community</title>
</head>
<body>
    <header>
        <h1>ac milan - archivio storico</h1>
        <nav class="menu">
            <ul>
                <li><a href="index.php">home</a></li>
                <li><a href="add.php">aggiungi</a></li>
                <li><a href="modify.php">modifica</a></li>
                <li><a href="delete.php">elimina</a></li>
            </ul>
        </nav>
    </header>

    <div class="container-forms">
        <!-- mostra l'errore sql solo se il try/catch ha intercettato un problema -->
        <?php if($errore!==""):?>
            <p><?=htmlspecialchars($errore)?></p>
        <?php endif;?>

        <!-- card dedicata all'inserimento di un nuovo giocatore -->
        <div class="card">
            <h2>aggiungi giocatore rossonero</h2>
            <form method="post" action="add.php">
                <input type="hidden" name="form_tipo" value="giocatore">
                <input type="text" name="nome" placeholder="nome giocatore (es. maldini)" required>
                <input type="text" name="ruolo" placeholder="ruolo (es. difensore)" required>
                <input type="number" name="maglia" placeholder="numero maglia" required>
                <input type="number" name="anno" placeholder="anno di arrivo" required>
                <input type="submit" value="aggiungi giocatore">
            </form>
        </div>

        <!-- card dedicata all'inserimento di un nuovo allenatore -->
        <div class="card">
            <h2>aggiungi allenatore</h2>
            <form method="post" action="add.php">
                <input type="hidden" name="form_tipo" value="allenatore">
                <input type="text" name="nome_allenatore" placeholder="nome allenatore (es. ancelotti)" required>
                <input type="text" name="periodo" placeholder="periodo (es. 2001-2009)" required>
                <input type="number" name="trofei_vinti" placeholder="trofei vinti in panchina" required>
                <input type="submit" value="aggiungi allenatore">
            </form>
        </div>

        <!-- card dedicata all'inserimento di un nuovo trofeo -->
        <div class="card">
            <h2>aggiungi trofeo in bacheca</h2>
            <form method="post" action="add.php">
                <input type="hidden" name="form_tipo" value="trofeo">
                <input type="text" name="nome_trofeo" placeholder="nome trofeo (es. champions league)" required>
                <input type="number" name="anno_vinto" placeholder="anno di vittoria" required>
                <input type="text" name="competizione" placeholder="competizione (es. internazionale)" required>
                <input type="submit" value="aggiungi trofeo">
            </form>
        </div>
    </div>

    <!-- logout tramite post per evitare chiusure di sessione accidentali da link get -->
    <div class="footer-logout">
        <form action="logout.php" method="POST">
            <button type="submit">esci (<?=htmlspecialchars($_SESSION["utente"])?>)</button>
        </form>
    </div>
</body>
</html>
