<?php
session_start();
require_once "classi.php";

try {
    $pdo = new PDO(
        "mysql:host=db;dbname=communitydb;charset=utf8mb4",
        getenv("DB_USER"),
        getenv("DB_PASSWORD")
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $giocatori = [];
    foreach ($pdo->query("SELECT * FROM GIOCATORE")->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $giocatori[] = new Giocatore(
            $r["Nome"],
            $r["Ruolo"],
            (int)$r["NumeroMaglia"],
            (int)$r["AnnoArrivo"],
            (int)$r["IdGiocatore"]
        );
    }

    $allenatori = [];
    foreach ($pdo->query("SELECT * FROM ALLENATORE")->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $allenatori[] = new Allenatore(
            $r["Nome"],
            $r["AnniPeriodo"],
            (int)$r["TrofeiVinti"],
            (int)$r["IdAllenatore"]
        );
    }

    $trofei = [];
    foreach ($pdo->query("SELECT * FROM TROFEO")->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $trofei[] = new Trofeo(
            $r["NomeTrofeo"],
            (int)$r["AnnoVinto"],
            $r["Competizione"],
            (int)$r["IdTrofeo"]
        );
    }

} catch (PDOException $e) {
    echo "Errore di connessione: " . htmlspecialchars($e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style_index.css">
    <title>Home - AC Milan Community</title>
</head>
<body>
    <header>
        <h1>AC Milan - Archivio Storico</h1>
        <nav class="menu">
            <ul>
                <li><a href="index.php">Home</a></li>
                <?php if (!empty($_SESSION["utente"])): ?>
                    <li><a href="add.php">Aggiungi</a></li>
                    <li><a href="modify.php">Modifica</a></li>
                    <li><a href="delete.php">Elimina</a></li>
                    <li><a href="logout.php">Logout (<?= htmlspecialchars($_SESSION["utente"]) ?>)</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Registrati</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    
    <div class="table-container">
        <?php if (isset($_GET["modificato"])): ?>
            <p>Elemento aggiornato correttamente nel database!</p>
        <?php endif; ?>

        <h2>Leggende Rossonere (Giocatori)</h2>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Ruolo</th>
                    <th>Numero Maglia</th>
                    <th>Anno Arrivo</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($giocatori)): ?>
                    <tr><td colspan="4">Nessun giocatore registrato</td></tr>
                <?php else: foreach ($giocatori as $g): ?>
                    <tr>
                        <td><?= htmlspecialchars($g->nome) ?></td>
                        <td><?= htmlspecialchars($g->ruolo) ?></td>
                        <td><?= $g->numeroMaglia ?></td>
                        <td><?= $g->annoArrivo ?></td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>

        <h2>Gli Allenatori</h2>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Nome Allenatore</th>
                    <th>Periodo</th>
                    <th>Trofei Vinti</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($allenatori)): ?>
                    <tr><td colspan="3">Nessun allenatore registrato</td></tr>
                <?php else: foreach ($allenatori as $a): ?>
                    <tr>
                        <td><?= htmlspecialchars($a->nome) ?></td>
                        <td><?= htmlspecialchars($a->anniPeriodo) ?></td>
                        <td><?= $a->trofeiVinti ?></td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>

        <h2>Bacheca Trofei</h2>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Trofeo</th>
                    <th>Anno</th>
                    <th>Competizione</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($trofei)): ?>
                    <tr><td colspan="3">Nessun trofeo registrato</td></tr>
                <?php else: foreach ($trofei as $t): ?>
                    <tr>
                        <td><?= htmlspecialchars($t->nomeTrofeo) ?></td>
                        <td><?= $t->annoVinto ?></td>
                        <td><?= htmlspecialchars($t->competizione) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>