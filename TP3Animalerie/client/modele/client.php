<?php

class client
{
    public  String $nom;
    public float  $totalAPaye;
    public  array $listeAnimaux=[];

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

    public function compterValeurAnimaux(array $valeurAnimaux)

    {
        $total=0.0;
        foreach ($valeurAnimaux as $animaux) {

            $total+= $animaux->getTotalAPaye();

        }

    }




}