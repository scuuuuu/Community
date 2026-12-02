<?php
require_once "auth.php";
richiediLogin();
require_once "classi.php";

$elementoDaModificare = null;
$tipoModifica = "";

try {
    $pdo = new PDO(
        "mysql:host=db;dbname=communitydb;charset=utf8mb4",
        getenv("DB_USER"),
        getenv("DB_PASSWORD")
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. SALVATAGGIO MODIFICHE (POST)
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $azione = $_POST["azione"] ?? "";

        if ($azione === "salva_giocatore") {
            $giocatore = new Giocatore(
                trim($_POST["nome"] ?? ""),
                trim($_POST["ruolo"] ?? ""),
                (int)($_POST["maglia"] ?? 0),
                (int)($_POST["anno"] ?? 0),
                (int)($_POST["id"] ?? 0)
            );

            $sql = "UPDATE GIOCATORE SET Nome = ?, Ruolo = ?, NumeroMaglia = ?, AnnoArrivo = ? WHERE IdGiocatore = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $giocatore->nome,
                $giocatore->ruolo,
                $giocatore->numeroMaglia,
                $giocatore->annoArrivo,
                $giocatore->id
            ]);

            header("Location: index.php?modificato=1");
            exit;
        }
        elseif ($azione === "salva_allenatore") {
            $allenatore = new Allenatore(
                trim($_POST["nome_allenatore"] ?? ""),
                trim($_POST["periodo"] ?? ""),
                (int)($_POST["trofei_vinti"] ?? 0),
                (int)($_POST["id"] ?? 0)
            );

            $sql = "UPDATE ALLENATORE SET Nome = ?, AnniPeriodo = ?, TrofeiVinti = ? WHERE IdAllenatore = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $allenatore->nome,
                $allenatore->anniPeriodo,
                $allenatore->trofeiVinti,
                $allenatore->id
            ]);

            header("Location: index.php?modificato=1");
            exit;
        }
        elseif ($azione === "salva_trofeo") {
            $trofeo = new Trofeo(
                trim($_POST["nome_trofeo"] ?? ""),
                (int)($_POST["anno_vinto"] ?? 0),
                trim($_POST["competizione"] ?? ""),
                (int)($_POST["id"] ?? 0)
            );

            $sql = "UPDATE TROFEO SET NomeTrofeo = ?, AnnoVinto = ?, Competizione = ? WHERE IdTrofeo = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $trofeo->nomeTrofeo,
                $trofeo->annoVinto,
                $trofeo->competizione,
                $trofeo->id
            ]);

            header("Location: index.php?modificato=1");
            exit;
        }
    }

    // 2. CARICAMENTO ELEMENTO SELEZIONATO PER IL FORM PRECOMPILATO (GET)
    if (isset($_GET["tipo"]) && isset($_GET["id"])) {
        $tipoModifica = $_GET["tipo"];
        $idSelezionato = (int)$_GET["id"];

        if ($tipoModifica === "giocatore") {
            $stmt = $pdo->prepare("SELECT * FROM GIOCATORE WHERE IdGiocatore = ?");
            $stmt->execute([$idSelezionato]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                $elementoDaModificare = new Giocatore(
                    $row["Nome"],
                    $row["Ruolo"],
                    (int)$row["NumeroMaglia"],
                    (int)$row["AnnoArrivo"],
                    (int)$row["IdGiocatore"]
                );
            }
        }
        elseif ($tipoModifica === "allenatore") {
            $stmt = $pdo->prepare("SELECT * FROM ALLENATORE WHERE IdAllenatore = ?");
            $stmt->execute([$idSelezionato]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                $elementoDaModificare = new Allenatore(
                    $row["Nome"],
                    $row["AnniPeriodo"],
                    (int)$row["TrofeiVinti"],
                    (int)$row["IdAllenatore"]
                );
            }
        }
        elseif ($tipoModifica === "trofeo") {
            $stmt = $pdo->prepare("SELECT * FROM TROFEO WHERE IdTrofeo = ?");
            $stmt->execute([$idSelezionato]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                $elementoDaModificare = new Trofeo(
                    $row["NomeTrofeo"],
                    (int)$row["AnnoVinto"],
                    $row["Competizione"],
                    (int)$row["IdTrofeo"]
                );
            }
        }
    }

    // 3. LETTURA ELENCHI COME OGGETTI DELLE CLASSI
    $giocatori = [];
    foreach ($pdo->query("SELECT * FROM GIOCATORE")->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $giocatori[] = new Giocatore($r["Nome"], $r["Ruolo"], (int)$r["NumeroMaglia"], (int)$r["AnnoArrivo"], (int)$r["IdGiocatore"]);
    }

    $allenatori = [];
    foreach ($pdo->query("SELECT * FROM ALLENATORE")->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $allenatori[] = new Allenatore($r["Nome"], $r["AnniPeriodo"], (int)$r["TrofeiVinti"], (int)$r["IdAllenatore"]);
    }

    $trofei = [];
    foreach ($pdo->query("SELECT * FROM TROFEO")->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $trofei[] = new Trofeo($r["NomeTrofeo"], (int)$r["AnnoVinto"], $r["Competizione"], (int)$r["IdTrofeo"]);
    }

} catch (PDOException $e) {
    echo "Errore database: " . htmlspecialchars($e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style_index.css">
    <title>Modifica - AC Milan Community</title>
</head>
<body>
    <header>
        <h1>AC Milan - Archivio Storico</h1>
        <nav class="menu">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="add.php">Aggiungi</a></li>
                <li><a href="modify.php">Modifica</a></li>
                <li><a href="delete.php">Elimina</a></li>
            </ul>
        </nav>
    </header>

    <div class="table-container">

        <?php if ($elementoDaModificare instanceof Giocatore): ?>
            <div class="card">
                <h2>Modifica Giocatore</h2>
                <form method="post" action="modify.php">
                    <input type="hidden" name="azione" value="salva_giocatore">
                    <input type="hidden" name="id" value="<?= $elementoDaModificare->id ?>">

                    <label>Nome Giocatore</label>
                    <input type="text" name="nome" value="<?= htmlspecialchars($elementoDaModificare->nome) ?>" required>

                    <label>Ruolo</label>
                    <input type="text" name="ruolo" value="<?= htmlspecialchars($elementoDaModificare->ruolo) ?>" required>

                    <label>Numero Maglia</label>
                    <input type="number" name="maglia" value="<?= $elementoDaModificare->numeroMaglia ?>" required>

                    <label>Anno di Arrivo</label>
                    <input type="number" name="anno" value="<?= $elementoDaModificare->annoArrivo ?>" required>

                    <input type="submit" value="Salva">
                    <a href="modify.php">Annulla</a>
                </form>
            </div>

        <?php elseif ($elementoDaModificare instanceof Allenatore): ?>
            <div class="card">
                <h2>Modifica Allenatore</h2>
                <form method="post" action="modify.php">
                    <input type="hidden" name="azione" value="salva_allenatore">
                    <input type="hidden" name="id" value="<?= $elementoDaModificare->id ?>">

                    <label>Nome Allenatore</label>
                    <input type="text" name="nome_allenatore" value="<?= htmlspecialchars($elementoDaModificare->nome) ?>" required>

                    <label>Periodo</label>
                    <input type="text" name="periodo" value="<?= htmlspecialchars($elementoDaModificare->anniPeriodo) ?>" required>

                    <label>Trofei Vinti</label>
                    <input type="number" name="trofei_vinti" value="<?= $elementoDaModificare->trofeiVinti ?>" required>

                    <input type="submit" value="Salva">
                    <a href="modify.php">Annulla</a>
                </form>
            </div>

        <?php elseif ($elementoDaModificare instanceof Trofeo): ?>
            <div class="card">
                <h2>Modifica Trofeo</h2>
                <form method="post" action="modify.php">
                    <input type="hidden" name="azione" value="salva_trofeo">
                    <input type="hidden" name="id" value="<?= $elementoDaModificare->id ?>">

                    <label>Nome Trofeo</label>
                    <input type="text" name="nome_trofeo" value="<?= htmlspecialchars($elementoDaModificare->nomeTrofeo) ?>" required>

                    <label>Anno di Vittoria</label>
                    <input type="number" name="anno_vinto" value="<?= $elementoDaModificare->annoVinto ?>" required>

                    <label>Competizione</label>
                    <input type="text" name="competizione" value="<?= htmlspecialchars($elementoDaModificare->competizione) ?>" required>

                    <input type="submit" value="Salva">
                    <a href="modify.php">Annulla</a>
                </form>
            </div>
        <?php endif; ?>

        <h2>Seleziona Giocatore da Modificare</h2>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Ruolo</th>
                    <th>Maglia</th>
                    <th>Anno Arrivo</th>
                    <th>Azione</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($giocatori as $g): ?>
                    <tr>
                        <td><?= htmlspecialchars($g->nome) ?></td>
                        <td><?= htmlspecialchars($g->ruolo) ?></td>
                        <td><?= $g->numeroMaglia ?></td>
                        <td><?= $g->annoArrivo ?></td>
                        <td><a href="modify.php?tipo=giocatore&id=<?= $g->id ?>">Modifica</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h2>Seleziona Allenatore da Modificare</h2>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Periodo</th>
                    <th>Trofei Vinti</th>
                    <th>Azione</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($allenatori as $a): ?>
                    <tr>
                        <td><?= htmlspecialchars($a->nome) ?></td>
                        <td><?= htmlspecialchars($a->anniPeriodo) ?></td>
                        <td><?= $a->trofeiVinti ?></td>
                        <td><a href="modify.php?tipo=allenatore&id=<?= $a->id ?>">Modifica</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h2>Seleziona Trofeo da Modificare</h2>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Trofeo</th>
                    <th>Anno</th>
                    <th>Competizione</th>
                    <th>Azione</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($trofei as $t): ?>
                    <tr>
                        <td><?= htmlspecialchars($t->nomeTrofeo) ?></td>
                        <td><?= $t->annoVinto ?></td>
                        <td><?= htmlspecialchars($t->competizione) ?></td>
                        <td><a href="modify.php?tipo=trofeo&id=<?= $t->id ?>">Modifica</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>