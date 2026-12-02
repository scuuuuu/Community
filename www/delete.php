<?php
require_once "auth.php";
richiediLogin();
try {
    $pdo = new PDO(
        "mysql:host=db;dbname=communitydb;charset=utf8mb4",
        getenv("DB_USER"),
        getenv("DB_PASSWORD")
    );

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST["id"] ?? "";
        $table = $_POST["table"] ?? "";

        if ($table === "giocatore") {
            $query = $pdo->prepare("DELETE FROM GIOCATORE WHERE IdGiocatore = ?");
            $query->execute([$id]);
        } elseif ($table === "allenatore") {
            $query = $pdo->prepare("DELETE FROM ALLENATORE WHERE IdAllenatore = ?");
            $query->execute([$id]);
        } elseif ($table === "trofeo") {
            $query = $pdo->prepare("DELETE FROM TROFEO WHERE IdTrofeo = ?");
            $query->execute([$id]);
        }

        header("Location: delete.php");
        exit;
    }

    $giocatori = $pdo->query("SELECT * FROM GIOCATORE")->fetchAll(PDO::FETCH_OBJ);
    $allenatori = $pdo->query("SELECT * FROM ALLENATORE")->fetchAll(PDO::FETCH_OBJ);
    $trofei = $pdo->query("SELECT * FROM TROFEO")->fetchAll(PDO::FETCH_OBJ);

} catch (PDOException $e) {
    echo "Errore: " . htmlspecialchars($e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style_index.css">
    <title>Elimina - AC Milan Community</title>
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
        <h2>Elimina Giocatori</h2>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Ruolo</th>
                    <th>Azione</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($giocatori as $g): ?>
                    <tr>
                        <td><?= htmlspecialchars($g->Nome) ?></td>
                        <td><?= htmlspecialchars($g->Ruolo) ?></td>
                        <td>
                            <form action="delete.php" method="POST" onsubmit="return confirm('Sei sicuro di voler eliminare questo giocatore?');">
                                <input type="hidden" name="id" value="<?= $g->IdGiocatore ?>">
                                <input type="hidden" name="table" value="giocatore">
                                <button type="submit">Elimina</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h2>Elimina Allenatori</h2>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Periodo</th>
                    <th>Azione</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($allenatori as $a): ?>
                    <tr>
                        <td><?= htmlspecialchars($a->Nome) ?></td>
                        <td><?= htmlspecialchars($a->AnniPeriodo) ?></td>
                        <td>
                            <form action="delete.php" method="POST" onsubmit="return confirm('Sei sicuro di voler eliminare questo allenatore?');">
                                <input type="hidden" name="id" value="<?= $a->IdAllenatore ?>">
                                <input type="hidden" name="table" value="allenatore">
                                <button type="submit">Elimina</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h2>Elimina Trofei</h2>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Trofeo</th>
                    <th>Anno</th>
                    <th>Azione</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($trofei as $t): ?>
                    <tr>
                        <td><?= htmlspecialchars($t->NomeTrofeo) ?></td>
                        <td><?= htmlspecialchars($t->AnnoVinto) ?></td>
                        <td>
                            <form action="delete.php" method="POST" onsubmit="return confirm('Sei sicuro di voler eliminare questo trofeo?');">
                                <input type="hidden" name="id" value="<?= $t->IdTrofeo ?>">
                                <input type="hidden" name="table" value="trofeo">
                                <button type="submit">Elimina</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>