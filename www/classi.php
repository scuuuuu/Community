<?php

class Giocatore {
    public ?int $id;
    public string $nome;
    public string $ruolo;
    public int $numeroMaglia;
    public int $annoArrivo;

    public function __construct(
        string $nome = "",
        string $ruolo = "",
        int $numeroMaglia = 0,
        int $annoArrivo = 0,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->nome = $nome;
        $this->ruolo = $ruolo;
        $this->numeroMaglia = $numeroMaglia;
        $this->annoArrivo = $annoArrivo;
    }
}

class Allenatore {
    public ?int $id;
    public string $nome;
    public string $anniPeriodo;
    public int $trofeiVinti;

    public function __construct(
        string $nome = "",
        string $anniPeriodo = "",
        int $trofeiVinti = 0,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->nome = $nome;
        $this->anniPeriodo = $anniPeriodo;
        $this->trofeiVinti = $trofeiVinti;
    }
}

class Trofeo {
    public ?int $id;
    public string $nomeTrofeo;
    public int $annoVinto;
    public string $competizione;

    public function __construct(
        string $nomeTrofeo = "",
        int $annoVinto = 0,
        string $competizione = "",
        ?int $id = null
    ) {
        $this->id = $id;
        $this->nomeTrofeo = $nomeTrofeo;
        $this->annoVinto = $annoVinto;
        $this->competizione = $competizione;
    }
}