<?php

//modello di dominio per un giocatore dell'archivio storico
class Giocatore{
    public ?int $id;
    public string $nome;
    public string $ruolo;
    public int $numeroMaglia;
    public int $annoArrivo;
    public ?int $idUtente;
    public string $autore;
    public int $likeCount;
    public int $dislikeCount;
    public int $votoUtente;

    //costruttore esplicito da array associativo (tipicamente una riga pdo)
    public function __construct(array $row=[]){
        //converte e normalizza i campi per evitare valori null o tipi incoerenti
        $this->id=isset($row["IdGiocatore"])?(int)$row["IdGiocatore"]:null;
        $this->nome=(string)($row["Nome"]??"");
        $this->ruolo=(string)($row["Ruolo"]??"");
        $this->numeroMaglia=(int)($row["NumeroMaglia"]??0);
        $this->annoArrivo=(int)($row["AnnoArrivo"]??0);
        //idUtente resta null se il record non è associato a un utente specifico
        $this->idUtente=isset($row["IdUtente"])&&$row["IdUtente"]!==null?(int)$row["IdUtente"]:null;
        $this->autore=(string)($row["Autore"]??"Community");
        //contatori aggregati dei voti e voto personale dell'utente corrente
        $this->likeCount=(int)($row["LikeCount"]??0);
        $this->dislikeCount=(int)($row["DislikeCount"]??0);
        $this->votoUtente=(int)($row["VotoUtente"]??0);
    }

    //verifica stretta di proprietà per abilitare modifica o eliminazione
    public function isAutore(?int $idUtenteCorrente): bool{
        return $idUtenteCorrente!==null&&$this->idUtente!==null&&$this->idUtente===$idUtenteCorrente;
    }

    //restituisce una descrizione compatta utile per log o riepiloghi
    public function riepilogo(): string{
        return "{$this->nome} (#{$this->numeroMaglia}) - {$this->ruolo}";
    }
}

//modello di dominio per un allenatore
class Allenatore{
    public ?int $id;
    public string $nome;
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

    //controlla se l'utente loggato ha creato questo record
    public function isAutore(?int $idUtenteCorrente): bool{
        return $idUtenteCorrente!==null&&$this->idUtente!==null&&$this->idUtente===$idUtenteCorrente;
    }
}

//modello di dominio per un trofeo in bacheca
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

    //verifica i permessi di gestione del trofeo
    public function isAutore(?int $idUtenteCorrente): bool{
        return $idUtenteCorrente!==null&&$this->idUtente!==null&&$this->idUtente===$idUtenteCorrente;
    }
}
