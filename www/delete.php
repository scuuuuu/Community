<?php
require_once "auth.php";
richiediLogin();
require_once "classi.php";

$idUtente=(int)$_SESSION["id_utente"];
//tetto massimo per i riepiloghi così la pagina resta leggera
$limiteRiepilogo=50;

try{
    $pdo=new PDO(
        "mysql:host=db;dbname=communitydb;charset=utf8mb4",
        getenv("DB_USER"),
        getenv("DB_PASSWORD")
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

    if($_SERVER["REQUEST_METHOD"]==="POST"){
        $id=(int)($_POST["id"]??0);
        $table=$_POST["table"]??"";

        //whitelist esplicita sulle tabelle e vincolo IdUtente per impedire cancellazioni altrui
        if($table==="giocatore"){
            $pdo->prepare("DELETE FROM GIOCATORE WHERE IdGiocatore = ? AND IdUtente = ?")->execute([$id,$idUtente]);
        }elseif($table==="allenatore"){
            $pdo->prepare("DELETE FROM ALLENATORE WHERE IdAllenatore = ? AND IdUtente = ?")->execute([$id,$idUtente]);
        }elseif($table==="trofeo"){
            $pdo->prepare("DELETE FROM TROFEO WHERE IdTrofeo = ? AND IdUtente = ?")->execute([$id,$idUtente]);
        }

        //redirect dopo post per evitare che un refresh ripeta l'eliminazione
        header("Location: delete.php");
        exit;
    }

    //binding esplicito intero necessario per usare :lim nella clausola limit
    $stmtG=$pdo->prepare("SELECT * FROM GIOCATORE WHERE IdUtente = :idUtente ORDER BY IdGiocatore DESC LIMIT :lim");
    $stmtG->bindValue(":idUtente",$idUtente,PDO::PARAM_INT);
    $stmtG->bindValue(":lim",$limiteRiepilogo,PDO::PARAM_INT);
    $stmtG->execute();
    $giocatori=array_map(fn($r)=>new Giocatore($r),$stmtG->fetchAll(PDO::FETCH_ASSOC));

    $stmtA=$pdo->prepare("SELECT * FROM ALLENATORE WHERE IdUtente = :idUtente ORDER BY IdAllenatore DESC LIMIT :lim");
    $stmtA->bindValue(":idUtente",$idUtente,PDO::PARAM_INT);
    $stmtA->bindValue(":lim",$limiteRiepilogo,PDO::PARAM_INT);
    $stmtA->execute();
    $allenatori=array_map(fn($r)=>new Allenatore($r),$stmtA->fetchAll(PDO::FETCH_ASSOC));

    $stmtT=$pdo->prepare("SELECT * FROM TROFEO WHERE IdUtente = :idUtente ORDER BY IdTrofeo DESC LIMIT :lim");
    $stmtT->bindValue(":idUtente",$idUtente,PDO::PARAM_INT);
    $stmtT->bindValue(":lim",$limiteRiepilogo,PDO::PARAM_INT);
    $stmtT->execute();
    $trofei=array_map(fn($r)=>new Trofeo($r),$stmtT->fetchAll(PDO::FETCH_ASSOC));
}catch(PDOException $e){
    echo "errore: ".htmlspecialchars($e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style_index.css">
    <title>elimina - ac milan community</title>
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

    <div class="table-container">
        <h2>elimina i tuoi giocatori (ultimi <?=$limiteRiepilogo?>)</h2>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead><tr><th>nome</th><th>ruolo</th><th>azione</th></tr></thead>
            <tbody>
                <?php if(empty($giocatori)):?>
                    <tr><td colspan="3">nessun giocatore inserito da te.</td></tr>
                <?php else: foreach($giocatori as $g):?>
                    <tr>
                        <td><?=htmlspecialchars($g->nome)?></td>
                        <td><?=htmlspecialchars($g->ruolo)?></td>
                        <td>
                            <form action="delete.php" method="POST" onsubmit="return confirm('sei sicuro di voler eliminare questo giocatore?');">
                                <input type="hidden" name="id" value="<?=$g->id?>">
                                <input type="hidden" name="table" value="giocatore">
                                <button type="submit">elimina</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; endif;?>
            </tbody>
        </table>

        <h2>elimina i tuoi allenatori (ultimi <?=$limiteRiepilogo?>)</h2>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead><tr><th>nome</th><th>periodo</th><th>azione</th></tr></thead>
            <tbody>
                <?php if(empty($allenatori)):?>
                    <tr><td colspan="3">nessun allenatore inserito da te.</td></tr>
                <?php else: foreach($allenatori as $a):?>
                    <tr>
                        <td><?=htmlspecialchars($a->nome)?></td>
                        <td><?=htmlspecialchars($a->anniPeriodo)?></td>
                        <td>
                            <form action="delete.php" method="POST" onsubmit="return confirm('sei sicuro di voler eliminare questo allenatore?');">
                                <input type="hidden" name="id" value="<?=$a->id?>">
                                <input type="hidden" name="table" value="allenatore">
                                <button type="submit">elimina</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; endif;?>
            </tbody>
        </table>

        <h2>elimina i tuoi trofei (ultimi <?=$limiteRiepilogo?>)</h2>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead><tr><th>trofeo</th><th>anno</th><th>azione</th></tr></thead>
            <tbody>
                <?php if(empty($trofei)):?>
                    <tr><td colspan="3">nessun trofeo inserito da te.</td></tr>
                <?php else: foreach($trofei as $t):?>
                    <tr>
                        <td><?=htmlspecialchars($t->nomeTrofeo)?></td>
                        <td><?=$t->annoVinto?></td>
                        <td>
                            <form action="delete.php" method="POST" onsubmit="return confirm('sei sicuro di voler eliminare questo trofeo?');">
                                <input type="hidden" name="id" value="<?=$t->id?>">
                                <input type="hidden" name="table" value="trofeo">
                                <button type="submit">elimina</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; endif;?>
            </tbody>
        </table>
    </div>

    <div class="footer-logout">
        <form action="logout.php" method="POST">
            <button type="submit">esci (<?=htmlspecialchars($_SESSION["utente"])?>)</button>
        </form>
    </div>
</body>
</html>
