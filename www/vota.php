<?php
//include l'helper di autenticazione e assicura che la sessione sia avviata
require_once "auth.php";
//blocca l'accesso anonimo: solo utenti loggati possono votare
richiediLogin();

//accetta solo richieste post provenienti dai form di voto
if($_SERVER["REQUEST_METHOD"]!=="POST"){
    header("Location: index.php");
    exit;
}

//recupera l'id utente dalla sessione per impedire voti falsificati a nome di altri
$idUtente=(int)$_SESSION["id_utente"];
//casta e normalizza id giocatore e valore del voto inviati dal form
$idGiocatore=(int)($_POST["id_giocatore"]??0);
$voto=(int)($_POST["voto"]??0);

//valida id e ammette esclusivamente like (+1) o dislike (-1)
if($idGiocatore<=0||($voto!==1&&$voto!==-1)){
    header("Location: index.php");
    exit;
}

try{
    //apre la connessione pdo verso il servizio mysql di docker
    $pdo=new PDO(
        "mysql:host=db;dbname=communitydb;charset=utf8mb4",
        getenv("DB_USER"),
        getenv("DB_PASSWORD")
    );
    //fa sollevare eccezioni in caso di errori sql o di connessione
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

    //recupera l'eventuale voto già espresso dall'utente per questo giocatore
    $stmt=$pdo->prepare("SELECT Voto FROM VOTO_GIOCATORE WHERE IdGiocatore = ? AND IdUtente = ?");
    $stmt->execute([$idGiocatore,$idUtente]);
    $attuale=$stmt->fetchColumn();

    if($attuale!==false&&(int)$attuale===$voto){
        //ripremendo lo stesso pulsante si rimuove il voto
        $pdo->prepare("DELETE FROM VOTO_GIOCATORE WHERE IdGiocatore = ? AND IdUtente = ?")
            ->execute([$idGiocatore,$idUtente]);
    }else{
        //inserisce o aggiorna il voto se esiste già la chiave univoca (IdGiocatore, IdUtente)
        $pdo->prepare("
            INSERT INTO VOTO_GIOCATORE (IdGiocatore, IdUtente, Voto)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE Voto = VALUES(Voto)
        ")->execute([$idGiocatore,$idUtente,$voto]);
    }
}catch(PDOException $e){
    //reindirizza alla home con flag di errore senza esporre dettagli del db
    header("Location: index.php?errore_voto=1");
    exit;
}

//redirect verso la home per aggiornare contatori e stato del voto
header("Location: index.php");
exit;
