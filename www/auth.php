<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function richiediLogin(): void {
    if (empty($_SESSION["utente"])) {
        header("Location: login.php");
        exit;
    }
}