<?php
session_start();
$errore = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $pdo = new PDO(
            "mysql:host=db;dbname=communitydb;charset=utf8mb4",
            getenv("DB_USER"),
            getenv("DB_PASSWORD")
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare("SELECT IdUtente, Username, PasswordHash FROM UTENTE WHERE Username = ?");
        $stmt->execute([$username]);
        $utente = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($utente && password_verify($password, $utente["PasswordHash"])) {
            $_SESSION["utente"] = $utente["Username"];
            header("Location: index.php");
            exit;
        } else {
            $errore = "Nome utente o password non validi";
        }
    } catch (PDOException $e) {
        $errore = "Errore database: " . htmlspecialchars($e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style_index.css">
    <title>Login - AC Milan Community</title>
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
            <h2>Accedi alla Community</h2>

            <?php if ($errore !== ""): ?>
                <p><?= htmlspecialchars($errore) ?></p>
            <?php endif; ?>

            <form method="post" action="login.php">
                <label>Nome utente</label>
                <input type="text" name="username" required>

                <label>Password</label>
                <input type="password" name="password" required>

                <input type="submit" value="Login">
            </form>

            <p>Non hai ancora un account? <a href="register.php">Registrati qui</a></p>
        </div>
    </div>
</body>
</html>