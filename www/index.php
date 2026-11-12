<?php
try {
    $pdo = new PDO(
        "mysql:host=db;dbname=communitydb;charset=utf8mb4",
        getenv("DB_USER"),
        getenv("DB_PASSWORD")
    );

    $giocatori = $pdo->query("SELECT * FROM GIOCATORE")->fetchAll(PDO::FETCH_OBJ);
    $allenatori = $pdo->query("SELECT * FROM ALLENATORE")->fetchAll(PDO::FETCH_OBJ);
    $trofei = $pdo->query("SELECT * FROM TROFEO")->fetchAll(PDO::FETCH_OBJ);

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
                <li><a href="add.php">Aggiungi</a></li>
                <li><a href="delete.php">Elimina</a></li>
            </ul>
        </nav>
    </header>
    
    <div class="table-container">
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
                    <tr><td colspan="4">Nessun giocatore registrato.</td></tr>
                <?php else: foreach ($giocatori as $g): ?>
                    <tr>
                        <td><?= htmlspecialchars($g->Nome) ?></td>
                        <td><?= htmlspecialchars($g->Ruolo) ?></td>
                        <td><?= htmlspecialchars($g->NumeroMaglia) ?></td>
                        <td><?= htmlspecialchars($g->AnnoArrivo) ?></td>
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
                    <tr><td colspan="3">Nessun allenatore registrato.</td></tr>
                <?php else: foreach ($allenatori as $a): ?>
                    <tr>
                        <td><?= htmlspecialchars($a->Nome) ?></td>
                        <td><?= htmlspecialchars($a->AnniPeriodo) ?></td>
                        <td><?= htmlspecialchars($a->TrofeiVinti) ?></td>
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
                    <tr><td colspan="3">Nessun trofeo registrato.</td></tr>
                <?php else: foreach ($trofei as $t): ?>
                    <tr>
                        <td><?= htmlspecialchars($t->NomeTrofeo) ?></td>
                        <td><?= htmlspecialchars($t->AnnoVinto) ?></td>
                        <td><?= htmlspecialchars($t->Competizione) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>