<?php
//controlla se una sessione è già attiva per evitare warning di php
if(session_status()===PHP_SESSION_NONE){
    //avvia la sessione solo quando serve davvero
    session_start();
}

//protegge le pagine riservate verificando la presenza di utente e id in sessione
function richiediLogin(): void{
    //se manca uno dei due dati l'utente non è autenticato correttamente
    if(empty($_SESSION["utente"])||empty($_SESSION["id_utente"])){
        header("Location: login.php");
        //interrompe subito lo script così il resto della pagina non viene eseguito
        exit;
    }
}
