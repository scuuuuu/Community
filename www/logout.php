<?php
//aggancia la sessione esistente prima di poterla svuotare
session_start();
//azzera l'array superglobale e rimuove i dati registrati nella sessione
$_SESSION=[];
session_unset();
//distrugge la sessione lato server
session_destroy();
//riporta alla pagina di login ed esce subito
header("Location: login.php");
exit;
