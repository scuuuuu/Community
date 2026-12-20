<?php
//avvia o riprende la sessione per leggere stato di login e id utente
session_start();
//carica i modelli di dominio (giocatore, allenatore, trofeo) e i metodi di controllo
require_once "classi.php";

//se l'utente è loggato serve per evidenziare il suo voto e mostrare modifica/elimina
$idUtenteCorrente=isset($_SESSION["id_utente"])?(int)$_SESSION["id_utente"]:null;
//paginazione lato server per limitare righe e memoria per richiesta
$perPagina=25;
//impedisce pagine minori di 1 se qualcuno altera il parametro in querystring
$pagina=max(1,(int)($_GET["page"]??1));
$offset=($pagina-1)*$perPagina;

try{
    //apre la connessione pdo verso il servizio mysql di docker
    $pdo=new PDO(
        "mysql:host=db;dbname=communitydb;charset=utf8mb4",
        getenv("DB_USER"),
        getenv("DB_PASSWORD")
    );
    //fa lanciare eccezioni in caso di errori sql o di connessione
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

    //calcola il numero totale di pagine partendo dal conteggio giocatori
    $totGiocatori=(int)$pdo->query("SELECT COUNT(*) FROM GIOCATORE")->fetchColumn();
    //almeno 1 pagina anche se la tabella è vuota
    $totPagine=max(1,(int)ceil($totGiocatori/$perPagina));

    //aggregazione separata in v_agg per non duplicare i conteggi con il join su v_me
    $sqlGiocatori="
        SELECT
            g.IdGiocatore,
            g.Nome,
            g.Ruolo,
            g.NumeroMaglia,
            g.AnnoArrivo,
            g.IdUtente,
            COALESCE(u.Username, 'Community') AS Autore,
            COALESCE(v_agg.LikeCount, 0) AS LikeCount,
            COALESCE(v_agg.DislikeCount, 0) AS DislikeCount,
            COALESCE(v_me.Voto, 0) AS VotoUtente
        FROM GIOCATORE g
        LEFT JOIN UTENTE u ON g.IdUtente = u.IdUtente
        LEFT JOIN (
            SELECT
                IdGiocatore,
                SUM(CASE WHEN Voto = 1 THEN 1 ELSE 0 END) AS LikeCount,
                SUM(CASE WHEN Voto = -1 THEN 1 ELSE 0 END) AS DislikeCount
            FROM VOTO_GIOCATORE
            GROUP BY IdGiocatore
        ) v_agg ON g.IdGiocatore = v_agg.IdGiocatore
        LEFT JOIN VOTO_GIOCATORE v_me
            ON g.IdGiocatore = v_me.IdGiocatore AND v_me.IdUtente = :idUtente
        ORDER BY g.IdGiocatore DESC
        LIMIT :limit OFFSET :offset
    ";
    $stmtG=$pdo->prepare($sqlGiocatori);
    //binding esplicito intero necessario per limit, offset e confronto su id utente
    $stmtG->bindValue(":idUtente",$idUtenteCorrente??0,PDO::PARAM_INT);
    $stmtG->bindValue(":limit",$perPagina,PDO::PARAM_INT);
    $stmtG->bindValue(":offset",$offset,PDO::PARAM_INT);
    $stmtG->execute();

    //converte le righe del db in oggetti giocatore
    $giocatori=[];
    foreach($stmtG->fetchAll(PDO::FETCH_ASSOC) as $r){
        $giocatori[]=new Giocatore($r);
    }

    //carica gli ultimi 25 allenatori con eventuale username dell'autore
    $allenatori=[];
    foreach($pdo->query("
        SELECT a.*, COALESCE(u.Username, 'Community') AS Autore
        FROM ALLENATORE a
        LEFT JOIN UTENTE u ON a.IdUtente = u.IdUtente
        ORDER BY a.IdAllenatore DESC
        LIMIT 25
    ")->fetchAll(PDO::FETCH_ASSOC) as $r){
        $allenatori[]=new Allenatore($r);
    }

    //carica gli ultimi 25 trofei con eventuale username dell'autore
    $trofei=[];
    foreach($pdo->query("
        SELECT t.*, COALESCE(u.Username, 'Community') AS Autore
        FROM TROFEO t
        LEFT JOIN UTENTE u ON t.IdUtente = u.IdUtente
        ORDER BY t.IdTrofeo DESC
        LIMIT 25
    ")->fetchAll(PDO::FETCH_ASSOC) as $r){
        $trofei[]=new Trofeo($r);
    }
}catch(PDOException $e){
    //stampa l'errore escapato per evitare xss durante il debug
    echo "errore di connessione: ".htmlspecialchars($e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style_index.css">
    <title>home - ac milan community</title>
</head>
<body>
    <header>
        <h1>ac milan - archivio storico</h1>
        <nav class="menu">
            <ul>
                <li><a href="index.php">home</a></li>
                <!-- mostra le azioni di scrittura solo agli utenti autenticati -->
                <?php if(!empty($_SESSION["utente"])):?>
                    <li><a href="add.php">aggiungi</a></li>
                    <li><a href="modify.php">modifica</a></li>
                    <li><a href="delete.php">elimina</a></li>
                <?php else:?>
                    <li><a href="login.php">login</a></li>
                    <li><a href="register.php">registrati</a></li>
                <?php endif;?>
            </ul>
        </nav>
    </header>

    <div class="table-container">
        <!-- messaggi di feedback dopo redirect prg -->
        <?php if(isset($_GET["modificato"])):?>
            <p>elemento aggiornato correttamente nel database!</p>
        <?php endif;?>
        <?php if(isset($_GET["registrato"])):?>
            <p>elemento inserito correttamente nel database!</p>
        <?php endif;?>

        <!-- tabella giocatori con voti e controlli di proprietà -->
        <h2>leggende rossonere (giocatori)</h2>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>nome</th><th>ruolo</th><th>numero maglia</th><th>anno arrivo</th><th>autore</th><th>valutazione</th><th>gestione</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($giocatori)):?>
                    <tr><td colspan="7">nessun giocatore registrato</td></tr>
                <?php else: foreach($giocatori as $g):?>
                    <tr>
                        <td><?=htmlspecialchars($g->nome)?></td>
                        <td><?=htmlspecialchars($g->ruolo)?></td>
                        <td><?=$g->numeroMaglia?></td>
                        <td><?=$g->annoArrivo?></td>
                        <td><?=htmlspecialchars($g->autore)?></td>
                        <td class="col-voti">
                            <span class="voto-num">👍 <?=$g->likeCount?></span>
                            <span class="voto-num">👎 <?=$g->dislikeCount?></span>
                            <?php if($idUtenteCorrente!==null):?>
                                <!-- form separati per distinguere in modo esplicito like e dislike -->
                                <form method="post" action="vota.php" class="voto-form">
                                    <input type="hidden" name="id_giocatore" value="<?=$g->id?>">
                                    <input type="hidden" name="voto" value="1">
                                    <button type="submit" class="btn-emoji <?=$g->votoUtente===1?'attivo':''?>" title="like">👍</button>
                                </form>
                                <form method="post" action="vota.php" class="voto-form">
                                    <input type="hidden" name="id_giocatore" value="<?=$g->id?>">
                                    <input type="hidden" name="voto" value="-1">
                                    <button type="submit" class="btn-emoji <?=$g->votoUtente===-1?'attivo':''?>" title="dislike">👎</button>
                                </form>
                            <?php endif;?>
                        </td>
                        <td>
                            <!-- nasconde le azioni sui record altrui; il controllo resta comunque sul server -->
                            <?php if($g->isAutore($idUtenteCorrente)):?>
                                <a href="modify.php?tipo=giocatore&id=<?=$g->id?>">modifica</a>
                                <form action="delete.php" method="POST" style="display:inline;" onsubmit="return confirm('sei sicuro di voler eliminare questo giocatore?');">
                                    <input type="hidden" name="id" value="<?=$g->id?>">
                                    <input type="hidden" name="table" value="giocatore">
                                    <button type="submit">elimina</button>
                                </form>
                            <?php else:?>
                                <span>—</span>
                            <?php endif;?>
                        </td>
                    </tr>
                <?php endforeach; endif;?>
            </tbody>
        </table>

        <!-- navigazione tra le pagine dei giocatori -->
        <p>
            pagina <?=$pagina?> di <?=$totPagine?>
            <?php if($pagina>1):?>
                | <a href="index.php?page=<?=$pagina-1?>">precedente</a>
            <?php endif;?>
            <?php if($pagina<$totPagine):?>
                | <a href="index.php?page=<?=$pagina+1?>">successiva</a>
            <?php endif;?>
        </p>

        <!-- tabella allenatori -->
        <h2>gli allenatori</h2>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead><tr><th>nome allenatore</th><th>periodo</th><th>trofei vinti</th><th>autore</th><th>gestione</th></tr></thead>
            <tbody>
                <?php if(empty($allenatori)):?>
                    <tr><td colspan="5">nessun allenatore registrato</td></tr>
                <?php else: foreach($allenatori as $a):?>
                    <tr>
                        <td><?=htmlspecialchars($a->nome)?></td>
                        <td><?=htmlspecialchars($a->anniPeriodo)?></td>
                        <td><?=$a->trofeiVinti?></td>
                        <td><?=htmlspecialchars($a->autore)?></td>
                        <td>
                            <?php if($a->isAutore($idUtenteCorrente)):?>
                                <a href="modify.php?tipo=allenatore&id=<?=$a->id?>">modifica</a>
                                <form action="delete.php" method="POST" style="display:inline;" onsubmit="return confirm('sei sicuro di voler eliminare questo allenatore?');">
                                    <input type="hidden" name="id" value="<?=$a->id?>">
                                    <input type="hidden" name="table" value="allenatore">
                                    <button type="submit">elimina</button>
                                </form>
                            <?php else:?>
                                <span>—</span>
                            <?php endif;?>
                        </td>
                    </tr>
                <?php endforeach; endif;?>
            </tbody>
        </table>

        <!-- tabella trofei -->
        <h2>bacheca trofei</h2>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead><tr><th>trofeo</th><th>anno</th><th>competizione</th><th>autore</th><th>gestione</th></tr></thead>
            <tbody>
                <?php if(empty($trofei)):?>
                    <tr><td colspan="5">nessun trofeo registrato</td></tr>
                <?php else: foreach($trofei as $t):?>
                    <tr>
                        <td><?=htmlspecialchars($t->nomeTrofeo)?></td>
                        <td><?=$t->annoVinto?></td>
                        <td><?=htmlspecialchars($t->competizione)?></td>
                        <td><?=htmlspecialchars($t->autore)?></td>
                        <td>
                            <?php if($t->isAutore($idUtenteCorrente)):?>
                                <a href="modify.php?tipo=trofeo&id=<?=$t->id?>">modifica</a>
                                <form action="delete.php" method="POST" style="display:inline;" onsubmit="return confirm('sei sicuro di voler eliminare questo trofeo?');">
                                    <input type="hidden" name="id" value="<?=$t->id?>">
                                    <input type="hidden" name="table" value="trofeo">
                                    <button type="submit">elimina</button>
                                </form>
                            <?php else:?>
                                <span>—</span>
                            <?php endif;?>
                        </td>
                    </tr>
                <?php endforeach; endif;?>
            </tbody>
        </table>
    </div>

    <!-- logout tramite post per evitare chiusure accidentali da link -->
    <?php if(!empty($_SESSION["utente"])):?>
        <div class="footer-logout">
            <form action="logout.php" method="POST">
                <button type="submit">esci (<?=htmlspecialchars($_SESSION["utente"])?>)</button>
            </form>
        </div>
    <?php endif;?>
</body>
</html>
