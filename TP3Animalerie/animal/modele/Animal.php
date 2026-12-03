<?php

class Animal
{
private String $sorte;
private float $cout;
private int $idProprio;


public function __construct(String $sorte, float $cout, int $idProprio ){

    $this->sorte = $sorte;
    $this->cout = $cout;
    $this->idProprio = $idProprio;
}

    public function getSorte(): string
    {
        return $this->sorte;
    }

    public function setSorte(string $sorte): void
    {
        $this->sorte = $sorte;
    }

    public function getCout(): float
    {
        return $this->cout;
    }

    public function setCout(float $cout): void
    {
        $this->cout = $cout;
    }

    public function getIdProprio(): int
    {
        return $this->idProprio;
    }

    public function setIdProprio(int $idProprio): void
    {
        $this->idProprio = $idProprio;
    }

function valideAnimal(String $sorte, float $cout):?array{
    $retMessage=null;
$sortAnimal=["chat", "chien", "hamster", "poisson"];
    if ($cout<=0 && $cout>=5000){
        $retMessage['cout'] = "Le coût doit être entre 0$ et 5000$";
    }
    if(in_array($sorte,$sortAnimal)){
        $retMessage['sorte'] = "L'espèce doit être comprise parmi (chat, chien, hamster,
poisson)";
    }


    return $retMessage;
}


}