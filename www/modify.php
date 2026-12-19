<?php
require_once "auth.php";
richiediLogin();
require_once "classi.php";

$idUtente=(int)$_SESSION["id_utente"];
$errore="";

try{
    $pdo=new PDO(
        "mysql:host=db;dbname=communitydb;charset=utf8mb4",
        getenv("DB_USER"),
        getenv("DB_PASSWORD")
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

    if($_SERVER["REQUEST_METHOD"]==="POST"){
        $tipo=$_POST["form_tipo"]??"";

        if($tipo==="giocatore"){
            $id=(int)($_POST["id_giocatore"]??0);
            //verifica sia l'esistenza del record sia la proprietà dell'utente loggato
            $stmt=$pdo->prepare("SELECT * FROM GIOCATORE WHERE IdGiocatore = ? AND IdUtente = ?");
            $stmt->execute([$id,$idUtente]);
            $row=$stmt->fetch(PDO::FETCH_ASSOC);

            if(!$row){
                $errore="giocatore non trovato o non tuo.";
            }else{
                $g=new Giocatore($row);
                //aggiornamento parziale: se un campo è vuoto resta il valore esistente
                if(trim($_POST["nome"]??"")!=="")$g->nome=trim($_POST["nome"]);
                if(trim($_POST["ruolo"]??"")!=="")$g->ruolo=trim($_POST["ruolo"]);
                if(($_POST["maglia"]??"")!=="")$g->numeroMaglia=(int)$_POST["maglia"];
                if(($_POST["anno"]??"")!=="")$g->annoArrivo=(int)$_POST["anno"];

                //ripete IdUtente nel where come doppia difesa lato database
                $pdo->prepare(
                    "UPDATE GIOCATORE SET Nome = ?, Ruolo = ?, NumeroMaglia = ?, AnnoArrivo = ?
                     WHERE IdGiocatore = ? AND IdUtente = ?"
                )->execute([$g->nome,$g->ruolo,$g->numeroMaglia,$g->annoArrivo,$id,$idUtente]);
                header("Location: index.php?modificato=1");
                exit;
            }
        }elseif($tipo==="allenatore"){
            $id=(int)($_POST["id_allenatore"]??0);
            $stmt=$pdo->prepare("SELECT * FROM ALLENATORE WHERE IdAllenatore = ? AND IdUtente = ?");
            $stmt->execute([$id,$idUtente]);
            $row=$stmt->fetch(PDO::FETCH_ASSOC);

            if(!$row){
                $errore="allenatore non trovato o non tuo.";
            }else{
                $a=new Allenatore($row);
                if(trim($_POST["nome_allenatore"]??"")!=="")$a->nome=trim($_POST["nome_allenatore"]);
                if(trim($_POST["periodo"]??"")!=="")$a->anniPeriodo=trim($_POST["periodo"]);
                if(($_POST["trofei_vinti"]??"")!=="")$a->trofeiVinti=(int)$_POST["trofei_vinti"];

                $pdo->prepare(
                    "UPDATE ALLENATORE SET Nome = ?, AnniPeriodo = ?, TrofeiVinti = ?
                     WHERE IdAllenatore = ? AND IdUtente = ?"
                )->execute([$a->nome,$a->anniPeriodo,$a->trofeiVinti,$id,$idUtente]);
                header("Location: index.php?modificato=1");
                exit;
            }
        }elseif($tipo==="trofeo"){
            $id=(int)($_POST["id_trofeo"]??0);
            $stmt=$pdo->prepare("SELECT * FROM TROFEO WHERE IdTrofeo = ? AND IdUtente = ?");
            $stmt->execute([$id,$idUtente]);
            $row=$stmt->fetch(PDO::FETCH_ASSOC);

            if(!$row){
                $errore="trofeo non trovato o non tuo.";
            }else{
                $t=new Trofeo($row);
                if(trim($_POST["nome_trofeo"]??"")!=="")$t->nomeTrofeo=trim($_POST["nome_trofeo"]);
                if(($_POST["anno_vinto"]??"")!=="")$t->annoVinto=(int)$_POST["anno_vinto"];
                if(trim($_POST["competizione"]??"")!=="")$t->competizione=trim($_POST["competizione"]);

                $pdo->prepare(
                    "UPDATE TROFEO SET NomeTrofeo = ?, AnnoVinto = ?, Competizione = ?
                     WHERE IdTrofeo = ? AND IdUtente = ?"
                )->execute([$t->nomeTrofeo,$t->annoVinto,$t->competizione,$id,$idUtente]);
                header("Location: index.php?modificato=1");
                exit;
            }
        }
    }
}catch(PDOException $e){
    $errore="errore durante l'aggiornamento.";
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style_index.css">
    <title>modifica - ac milan community</title>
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
            <h2>modifica giocatore</h2>
            <form method="post" action="modify.php">
                <input type="hidden" name="form_tipo" value="giocatore">
                <!-- precompila l'id solo se si arriva dal link di modifica del giocatore -->
                <input type="number" name="id_giocatore" value="<?=htmlspecialchars((string)(($_GET["tipo"]??"")==="giocatore"?($_GET["id"]??""):""))?>" placeholder="id giocatore" required>
                <input type="text" name="nome" placeholder="nuovo nome (opzionale)">
                <input type="text" name="ruolo" placeholder="nuovo ruolo (opzionale)">
                <input type="number" name="maglia" placeholder="nuovo numero maglia (opzionale)">
                <input type="number" name="anno" placeholder="nuovo anno arrivo (opzionale)">
                <input type="submit" value="salva giocatore">
            </form>
        </div>

        <div class="card">
            <h2>modifica allenatore</h2>
            <form method="post" action="modify.php">
                <input type="hidden" name="form_tipo" value="allenatore">
                <input type="number" name="id_allenatore" value="<?=htmlspecialchars((string)(($_GET["tipo"]??"")==="allenatore"?($_GET["id"]??""):""))?>" placeholder="id allenatore" required>
                <input type="text" name="nome_allenatore" placeholder="nuovo nome (opzionale)">
                <input type="text" name="periodo" placeholder="nuovo periodo (opzionale)">
                <input type="number" name="trofei_vinti" placeholder="nuovi trofei (opzionale)">
                <input type="submit" value="salva allenatore">
            </form>
        </div>

        <div class="card">
            <h2>modifica trofeo</h2>
            <form method="post" action="modify.php">
                <input type="hidden" name="form_tipo" value="trofeo">
                <input type="number" name="id_trofeo" value="<?=htmlspecialchars((string)(($_GET["tipo"]??"")==="trofeo"?($_GET["id"]??""):""))?>" placeholder="id trofeo" required>
                <input type="text" name="nome_trofeo" placeholder="nuovo nome trofeo (opzionale)">
                <input type="number" name="anno_vinto" placeholder="nuovo anno (opzionale)">
                <input type="text" name="competizione" placeholder="nuova competizione (opzionale)">
                <input type="submit" value="salva trofeo">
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
