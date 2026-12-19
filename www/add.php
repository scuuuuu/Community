<?php
require_once "auth.php";
//impedisce l'accesso anonimo alla pagina di inserimento
richiediLogin();

//l'autore viene sempre letto dalla sessione per evitare falsificazioni dal form
$idUtente=(int)$_SESSION["id_utente"];
$errore="";

if($_SERVER["REQUEST_METHOD"]==="POST"){
    //identifica quale card ha inviato la richiesta
    $tipoForm=$_POST["form_tipo"]??"";

    try{
        $pdo=new PDO(
            "mysql:host=db;dbname=communitydb;charset=utf8mb4",
            getenv("DB_USER"),
            getenv("DB_PASSWORD")
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

        //inserisce un nuovo giocatore con cast numerico sui campi interi
        if($tipoForm==="giocatore"){
            $sql="INSERT INTO GIOCATORE (Nome, Ruolo, NumeroMaglia, AnnoArrivo, IdUtente) VALUES (?, ?, ?, ?, ?)";
            $pdo->prepare($sql)->execute([
                trim($_POST["nome"]??""),
                trim($_POST["ruolo"]??""),
                (int)($_POST["maglia"]??0),
                (int)($_POST["anno"]??0),
                $idUtente
            ]);
            //pattern post/redirect/get per evitare duplicati al refresh
            header("Location: index.php?registrato=1");
            exit;
        }
        //inserisce un nuovo allenatore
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
        //inserisce un nuovo trofeo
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
        <?php if($errore!==""):?>
            <p><?=htmlspecialchars($errore)?></p>
        <?php endif;?>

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

    <div class="footer-logout">
        <form action="logout.php" method="POST">
            <button type="submit">esci (<?=htmlspecialchars($_SESSION["utente"])?>)</button>
        </form>
    </div>
</body>
</html>
