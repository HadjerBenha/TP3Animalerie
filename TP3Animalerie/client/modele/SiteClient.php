<?php

require_once __DIR__ . "/client.php";
require_once __DIR__ . "/../../dbClient/PDOAssistant.php";

class SiteClient{
    private  $pdoChargeur;
    public function __construct(){
        $this->pdoChargeur = new PDOAssistant();
    }

    function  creeClient(string $nom, float $totalAPaye):? array
    {
        return $this->pdoChargeur->executeRequete(
            "INSERT INTO client(nom,montantTotalPaye) VALUES(?,?)",[$nom,$totalAPaye]);

    }

    public function retrouveToutClient(): array
    {
        $retVal= [];
        $reponse= $this->pdoChargeur->executeRequete("SELECT * FROM client");
        if (array_key_exists(["resultat"])&& is_array($reponse["resultat"])){
            foreach ($reponse["resultat"] as $clientFromBD){

                $retVal[] =new Client( $clientFromBD["nom"],$clientFromBD["montantTotalPaye"]);
            }
        }
        return $retVal;
    }

    function retrouveToutClientFixe():array
    {
        require_once  __DIR__ . "/client.php";
        return[
            new client("Jean Pierre",245.54 ),
            new client("Zaho Artistr",500.00 ),
            new client("Dereck Jones",124.0),
            new client("Crush Coulibaly",920.4 ),
            new client("Chantal Taiba",405 ),
            new client("Larry Mode",565 ),
            new client("Oliver stones",345 ),
            new client("olive Oceane",456 ),
            new client("Aude Danielle",245 ),
            new client("Cecile Manourie",245 ),

        ];

    }

    public function valideClient(string $nom, float $montantTotal): ?array
    {
        $retMessage = null;
        $tailleNom = mb_strlen(trim($nom));

        if ($tailleNom <= 5) {
            $retMessage['nom'] = "nom trop cours: moins de 5 caractère ";
        }
        if ($montantTotal < 0) {
            $retMessage['montantTotal'] = "Le montant ne peut pas etre négatif ";
        }
        return $retMessage;
    }
}

