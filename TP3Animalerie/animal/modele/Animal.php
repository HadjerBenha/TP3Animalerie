<?php

class Animal
{
    private string $sorte;
    private float $cout;
    private int $idProprio;
    const SORTANIMAL = ["chat", "chien", "hamster", "poisson"];
    const TAXE = 1.14975;
    const IDANIMALERIE = 1;


    public function __construct(string $sorte, float $cout, int $idProprio = self::IDANIMALERIE)
    {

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

    public static function validerSorte(string $sorte): ?array
    {
        $retMessage = null;

        if (!in_array(strtolower(trim($sorte)), self::SORTANIMAL)) {
            $retMessage['sorte'] = "L'espèce doit être comprise parmi (chat, chien, hamster,poisson)";
        }
        return $retMessage;
    }

    public static function validerCout(float $cout): ?array
    {
        $retMessage = null;

        if ($cout < 0 || $cout > 5000) {
            $retMessage['cout'] = "Le coût doit être entre 0$ et 5000$";
        }

        return $retMessage;
    }


    public function calculerCoutTTC(): float
    {

        $coutTTC = round(($this->cout * self::TAXE), 2);
        return $coutTTC;
    }

}