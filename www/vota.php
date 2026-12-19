<?php
require_once "auth.php";
richiediLogin();

//accetta solo richieste post provenienti dai form di voto
if($_SERVER["REQUEST_METHOD"]!=="POST"){
    header("Location: index.php");
    exit;
}

$idUtente=(int)$_SESSION["id_utente"];
$idGiocatore=(int)($_POST["id_giocatore"]??0);
$voto=(int)($_POST["voto"]??0);

//valida id e ammette esclusivamente like (+1) o dislike (-1)
if($idGiocatore<=0||($voto!==1&&$voto!==-1)){
    header("Location: index.php");
    exit;
}

try{
    $pdo=new PDO(
        "mysql:host=db;dbname=communitydb;charset=utf8mb4",
        getenv("DB_USER"),
        getenv("DB_PASSWORD")
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

    //recupera l'eventuale voto già espresso dall'utente per questo giocatore
    $stmt=$pdo->prepare("SELECT Voto FROM VOTO_GIOCATORE WHERE IdGiocatore = ? AND IdUtente = ?");
    $stmt->execute([$idGiocatore,$idUtente]);
    $attuale=$stmt->fetchColumn();

    if($attuale!==false&&(int)$attuale===$voto){
        //toggle: ripremendo lo stesso pulsante si rimuove il voto
        $pdo->prepare("DELETE FROM VOTO_GIOCATORE WHERE IdGiocatore = ? AND IdUtente = ?")
            ->execute([$idGiocatore,$idUtente]);
    }else{
        //upsert: inserisce o aggiorna il voto se esiste già la chiave univoca (IdGiocatore, IdUtente)
        $pdo->prepare("
            INSERT INTO VOTO_GIOCATORE (IdGiocatore, IdUtente, Voto)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE Voto = VALUES(Voto)
        ")->execute([$idGiocatore,$idUtente,$voto]);
    }
}catch(PDOException $e){
    header("Location: index.php?errore_voto=1");
    exit;
}

header("Location: index.php");
exit;
