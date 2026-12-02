<?php
require_once "auth.php";
richiediLogin();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $tipoForm = $_POST["form_tipo"] ?? "";

    try {
        $pdo = new PDO(
            "mysql:host=db;dbname=communitydb;charset=utf8mb4",
            getenv("DB_USER"),
            getenv("DB_PASSWORD")
        );

        // 1. Inserimento Giocatore
        if ($tipoForm === "giocatore") {
            $nome = $_POST["nome"] ?? "";
            $ruolo = $_POST["ruolo"] ?? "";
            $maglia = $_POST["maglia"] ?? "";
            $anno = $_POST["anno"] ?? "";

            $sql = "INSERT INTO GIOCATORE (Nome, Ruolo, NumeroMaglia, AnnoArrivo) VALUES (?, ?, ?, ?)";
            $query = $pdo->prepare($sql);
            $query->execute([$nome, $ruolo, $maglia, $anno]);

            header("Location: index.php?registrato=1");
            exit;
        }
        // 2. Inserimento Allenatore
        elseif ($tipoForm === "allenatore") {
            $nome = $_POST["nome_allenatore"] ?? "";
            $periodo = $_POST["periodo"] ?? "";
            $trofei = $_POST["trofei_vinti"] ?? "";

            $sql = "INSERT INTO ALLENATORE (Nome, AnniPeriodo, TrofeiVinti) VALUES (?, ?, ?)";
            $query = $pdo->prepare($sql);
            $query->execute([$nome, $periodo, $trofei]);

            header("Location: index.php?registrato=1");
            exit;
        }
        // 3. Inserimento Trofeo
        elseif ($tipoForm === "trofeo") {
            $nome_trofeo = $_POST["nome_trofeo"] ?? "";
            $anno_vinto = $_POST["anno_vinto"] ?? "";
            $competizione = $_POST["competizione"] ?? "";

            $sql = "INSERT INTO TROFEO (NomeTrofeo, AnnoVinto, Competizione) VALUES (?, ?, ?)";
            $query = $pdo->prepare($sql);
            $query->execute([$nome_trofeo, $anno_vinto, $competizione]);

            header("Location: index.php?registrato=1");
            exit;
        }

    } catch (PDOException $e) {
        echo "<script>
                alert('Errore durante l\'inserimento nel database!');
                window.location.href = 'add.php'; 
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style_index.css">
    <title>Aggiungi - AC Milan Community</title>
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

    <div class="container-forms">
        <!-- Form Giocatore -->
        <div class="card">
            <h2>Aggiungi Giocatore Rossonero</h2>
            <form method="post" action="">
                <input type="hidden" name="form_tipo" value="giocatore">
                <input type="text" name="nome" placeholder="Nome Giocatore (es. Maldini)" required>
                <input type="text" name="ruolo" placeholder="Ruolo (es. Difensore)" required>
                <input type="number" name="maglia" placeholder="Numero Maglia" required>
                <input type="number" name="anno" placeholder="Anno di Arrivo" required>
                <input type="submit" value="Aggiungi Giocatore">
            </form>
        </div>

        <!-- Form Allenatore -->
        <div class="card">
            <h2>Aggiungi Allenatore</h2>
            <form method="post" action="">
                <input type="hidden" name="form_tipo" value="allenatore">
                <input type="text" name="nome_allenatore" placeholder="Nome Allenatore (es. Ancelotti)" required>
                <input type="text" name="periodo" placeholder="Periodo (es. 2001-2009)" required>
                <input type="number" name="trofei_vinti" placeholder="Trofei vinti in panchina" required>
                <input type="submit" value="Aggiungi Allenatore">
            </form>
        </div>

        <!-- Form Trofeo -->
        <div class="card">
            <h2>Aggiungi Trofeo in Bacheca</h2>
            <form method="post" action="">
                <input type="hidden" name="form_tipo" value="trofeo">
                <input type="text" name="nome_trofeo" placeholder="Nome Trofeo (es. Champions League)" required>
                <input type="number" name="anno_vinto" placeholder="Anno di Vittoria" required>
                <input type="text" name="competizione" placeholder="Competizione (es. Internazionale)" required>
                <input type="submit" value="Aggiungi Trofeo">
            </form>
        </div>
    </div>
</body>
</html>