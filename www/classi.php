<?php

class Giocatore{
    //identificativo primario del record; null se l'oggetto non arriva ancora dal db
    public ?int $id;
    public string $nome;
    public string $ruolo;
    public int $numeroMaglia;
    public int $annoArrivo;
    //chiave esterna verso l'autore del record; null se non associato a un utente
    public ?int $idUtente;
    public string $autore;
    //contatori aggregati dei voti e voto espresso dall'utente loggato (0 se assente)
    public int $likeCount;
    public int $dislikeCount;
    public int $votoUtente;

    //costruttore esplicito da array associativo (tipicamente una riga pdo)
    public function __construct(array $row=[]){
        //converte e normalizza i campi per evitare null o tipi incoerenti con le proprietà
        $this->id=isset($row["IdGiocatore"])?(int)$row["IdGiocatore"]:null;
        $this->nome=(string)($row["Nome"]??"");
        $this->ruolo=(string)($row["Ruolo"]??"");
        $this->numeroMaglia=(int)($row["NumeroMaglia"]??0);
        $this->annoArrivo=(int)($row["AnnoArrivo"]??0);
        //verifica esplicita su !== null per non scartare un eventuale id 0 in fase di cast
        $this->idUtente=isset($row["IdUtente"])&&$row["IdUtente"]!==null?(int)$row["IdUtente"]:null;
        //default quando la query non trova uno username collegato
        $this->autore=(string)($row["Autore"]??"Community");
        $this->likeCount=(int)($row["LikeCount"]??0);
        $this->dislikeCount=(int)($row["DislikeCount"]??0);
        $this->votoUtente=(int)($row["VotoUtente"]??0);
    }

    //verifica stretta di proprietà: richiede entrambi gli id non null e identici per tipo e valore
    public function isAutore(?int $idUtenteCorrente): bool{
        return $idUtenteCorrente!==null&&$this->idUtente!==null&&$this->idUtente===$idUtenteCorrente;
    }

    //restituisce una descrizione compatta utile per log, debug o riepiloghi
    public function riepilogo(): string{
        return "{$this->nome} (#{$this->numeroMaglia}) - {$this->ruolo}";
    }
}
class Allenatore{
    public ?int $id;
    public string $nome;
    //stringa per gestire intervalli testuali come "2001-2009" o stagioni multiple
    public string $anniPeriodo;
    public int $trofeiVinti;
    public ?int $idUtente;
    public string $autore;

    //mappa i campi sql sulle proprietà tipizzate della classe
    public function __construct(array $row=[]){
        $this->id=isset($row["IdAllenatore"])?(int)$row["IdAllenatore"]:null;
        $this->nome=(string)($row["Nome"]??"");
        $this->anniPeriodo=(string)($row["AnniPeriodo"]??"");
        $this->trofeiVinti=(int)($row["TrofeiVinti"]??0);
        $this->idUtente=isset($row["IdUtente"])&&$row["IdUtente"]!==null?(int)$row["IdUtente"]:null;
        $this->autore=(string)($row["Autore"]??"Community");
    }

    //controlla se l'utente loggato ha creato questo record per abilitare modifica o eliminazione
    public function isAutore(?int $idUtenteCorrente): bool{
        return $idUtenteCorrente!==null&&$this->idUtente!==null&&$this->idUtente===$idUtenteCorrente;
    }
}
class Trofeo{
    public ?int $id;
    public string $nomeTrofeo;
    public int $annoVinto;
    public string $competizione;
    public ?int $idUtente;
    public string $autore;

    //inizializza il trofeo partendo dalla riga restituita dal database
    public function __construct(array $row=[]){
        $this->id=isset($row["IdTrofeo"])?(int)$row["IdTrofeo"]:null;
        $this->nomeTrofeo=(string)($row["NomeTrofeo"]??"");
        $this->annoVinto=(int)($row["AnnoVinto"]??0);
        $this->competizione=(string)($row["Competizione"]??"");
        $this->idUtente=isset($row["IdUtente"])&&$row["IdUtente"]!==null?(int)$row["IdUtente"]:null;
        $this->autore=(string)($row["Autore"]??"Community");
    }

    //verifica stretta dei permessi di gestione sul trofeo
    public function isAutore(?int $idUtenteCorrente): bool{
        return $idUtenteCorrente!==null&&$this->idUtente!==null&&$this->idUtente===$idUtenteCorrente;
    }
}
