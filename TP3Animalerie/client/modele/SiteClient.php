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
            "INSERT INTO client(nom,nombre_animaux,montantTotalPaye) VALUES(?,?,?)",[$nom,0,$totalAPaye]);

    }

    public function retrouveToutClient(): array
    {
        $retVal= [];
        $reponse= $this->pdoChargeur->executeRequete("SELECT * FROM client");
        if (array_key_exists("resultat",$reponse)){
            foreach ($reponse["resultat"] as $clientFromBD){

                $retVal[] =new Client( $clientFromBD["nom"],$clientFromBD["nombre_animaux"],$clientFromBD["montantTotalPaye"]);
            }
        }
        return $retVal;
    }

    function retrouveToutClientFixe():array
    {
        require_once  __DIR__ . "/client.php";
        return[
            new client("Jean Pierre",245.54 ),
            new client("Zaho",500.00 ),
            new client("Dereck Jones",124.0),
            new client("Crush C",920.4 ),
            new client("Aude Danielle",245 )
        ];

    }

    static function valideClient(string $nom, float $montantTotal): ?array
    {
        $retMessage = null;
        $tailleNom = mb_strlen(trim($nom));
        if ($tailleNom <= 2) {
            $retMessage['nom'] = "nom trop cours: moins de 3 caractère ";
        }
        if ($montantTotal < 0) {
            $retMessage['montantTotal'] = "Le montant ne peut pas etre négatif ";
        }
        return $retMessage;
    }
}

