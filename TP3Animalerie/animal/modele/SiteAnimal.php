<?php

require_once __DIR__ . "/Bonbon.php";
require_once __DIR__ . "/../../dbAnimal/PDOAssistant.php";

class SiteAnimal
{

    private PDOAssistant $pdoChargeur;

    public function __construct()
    {
        $this->pdoChargeur = new PDOAssistant();
        //$this->pdoChargeur->chargeModele();
    }


    function creeBonbon(string $nom, float $cout): ?array
    {
        return $this->pdoChargeur->executeRequete(
            "INSERT INTO animal(nom,cout) VALUES(?,?)", $nom, $cout);
    }

    function retrouveToutBonbons(): array
    {
        $retVal = [];
        $reponse = $this->pdoChargeur->executeRequete("SELECT * FROM animal");
        if (array_key_exists("resultat", $reponse)) {
            foreach ($reponse["resultat"] as $bonbonFromBD) {
                $retVal[] = new Bonbon($bonbonFromBD["nom"], $bonbonFromBD["cout"]);
            }
        }
        return $retVal;
    }

    function retrouveToutBonbonFixe()
    {
        require_once __DIR__ . "/Bonbon.php";
        return [
            new bonbon("M&M", 3.45),
            new bonbon("Mars", 1.99),
            new bonbon("Jujube", 0.15),
            new bonbon("Sweet16", 5.49),
        ];
    }

    static function valideBonbon(string $nom, float $cout): ?array
    {
        $retMessage = null;
        $tailleNom = mb_strlen($nom);
        if ($tailleNom <= 2) {
            $retMessage['nom'] = "nom trop cours: moins de 3 caractère ";
        }
        if ($cout < 0) {
            $retMessage['cout'] = "cout négatif ";
        }
        return $retMessage;
    }
}