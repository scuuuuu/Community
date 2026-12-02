<?php
session_start();
$errore = "";
$successo = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {
        $errore = "Inserisci nome utente e password";
    } else {
        try {
            $pdo = new PDO(
                "mysql:host=db;dbname=communitydb;charset=utf8mb4",
                getenv("DB_USER"),
                getenv("DB_PASSWORD")
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Controlla se l'username esiste già
            $check = $pdo->prepare("SELECT IdUtente FROM UTENTE WHERE Username = ?");
            $check->execute([$username]);

            if ($check->fetch()) {
                $errore = "Questo nome utente è già in us";
            } else {
                // Genera l'hash sicuro della password (mai in chiaro)
                $hash = password_hash($password, PASSWORD_DEFAULT);

                $ins = $pdo->prepare("INSERT INTO UTENTE (Username, PasswordHash) VALUES (?, ?)");
                $ins->execute([$username, $hash]);

                $successo = "Registrazione completata! Ora puoi effettuare il login";
            }
        } catch (PDOException $e) {
            $errore = "Errore database: " . htmlspecialchars($e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style_index.css">
    <title>Registrazione - AC Milan Community</title>
</head>
<body>
    <header>
        <h1>AC Milan - Archivio Storico</h1>
        <nav class="menu">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Registrati</a></li>
            </ul>
        </nav>
    </header>

    <div class="table-container">
        <div class="card">
            <h2>Registrati alla Community</h2>

            <?php if ($errore !== ""): ?>
                <p><?= htmlspecialchars($errore) ?></p>
            <?php endif; ?>

            <?php if ($successo !== ""): ?>
                <p><?= htmlspecialchars($successo) ?> <a href="login.php">Vai al Login</a></p>
            <?php endif; ?>

            <form method="post" action="register.php">
                <label>Nome utente</label>
                <input type="text" name="username" required>

                <label>Password</label>
                <input type="password" name="password" required>

                <input type="submit" value="Registrati">
            </form>

            <p>Hai già un account? <a href="login.php">Accedi qui</a></p>
        </div>
    </div>
</body>
</html>