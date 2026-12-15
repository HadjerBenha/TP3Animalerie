<?php

class client
{
    private string $nom;
    private float $totalAPaye;
    private array $listeAnimaux = [];

    /**
     * @param String $nom
     * @param float $totalAPaye
     */
    public function __construct(string $nom, float $totalAPaye)
    {
        $this->nom = $nom;
        $this->totalAPaye = $totalAPaye;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function getTotalAPaye(): float
    {
        return $this->totalAPaye;
    }

    public function setTotalAPaye(float $totalAPaye): void
    {
        $this->totalAPaye = $totalAPaye;
    }

    public function getListeAnimaux(): array
    {
        return $this->listeAnimaux;
    }

    public function setListeAnimaux(array $listeAnimaux): void
    {
        $this->listeAnimaux = $listeAnimaux;
    }

    public function compterValeurAnimaux()

    {
        $total = 0.0;
        foreach ($this->listeAnimaux as $animaux) {

            $total += $animaux->getCout();

        }
        $this->totalAPaye = $total;
        return $total;
    }


}