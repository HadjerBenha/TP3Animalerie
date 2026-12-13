<?php

require_once __DIR__ . "/Animal.php";
require_once __DIR__ . "/../../dbAnimal/PDOAssistant.php";

class SiteAnimal
{

    private PDOAssistant $pdoChargeur;

    public function __construct()
    {
        $this->pdoChargeur = new PDOAssistant();

    }


    function creeAnimal(string $sorte, float $cout, int $idProprio = Animal::IDANIMALERIE): ?array
    {
        return $this->pdoChargeur->executeRequete(
            "INSERT INTO animal(sorte,cout, idProprio) VALUES(?,?,?)", $sorte, $cout, $idProprio);
    }

    function retrouveToutLesAnimaux(): array
    {
        $retVal = [];
        $reponse = $this->pdoChargeur->executeRequete("SELECT * FROM animal");
        if (array_key_exists("resultat", $reponse)) {
            foreach ($reponse["resultat"] as $animalFromBD) {
                $retVal[] = new Animal($animalFromBD["sorte"], (float)$animalFromBD["cout"], (int)$animalFromBD["idProprio"]);
            }
        }
        return $retVal;
    }


    static function valideNombre($nombre): ?array
    {
        $retMessage = null;

        if ($nombre < 1 || $nombre > 10) {
            $retMessage['nombre'] = "le nombre d'animaux à ajouter  doit être entre 1 et 10";
        }

        return $retMessage;
    }
}