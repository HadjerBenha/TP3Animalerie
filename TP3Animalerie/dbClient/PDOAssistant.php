<?php


class PDOAssistant
{

    private $pdo;
    const dsn = "sqlite:" . __dir__ . "/formatif10.sqlite";
    const sqlFile = __DIR__ . '/formatif10.sql';

    public function __construct(bool $isExecuteCreationscript = false)
    {
        $this->lancerPDO();
        if ($isExecuteCreationscript) {
            $this->executeScriptDeBase();
        }

    }

    function chargeInformations(): InfoModele
    {
        $sql = "select * from information";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        $informations = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $info = [];
        foreach ($informations as $information) {
            $info[] = $information;
        }

        return $info;
    }

    public function executeRequete(string $sql, ...$params): array
    {
        $retVal = [];

        try {
            $stmt = $this->pdo->prepare($sql); // ajoute de la sécurité et empêche des attaques par injection sql!
            if ($stmt->execute($params)) {
                $retVal["resultat"] = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (PDOException $e) {
            $retVal["message"] = $e->getMessage();
        }
        return $retVal;
    }

    /**
     * @return PDO
     */
    private function lancerPDO()
    {
        // charger le moteur BD
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
//            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
        ];
        $this->pdo = new PDO(PDOAssistant::dsn, null, null, $options);
    }

    /**
     * @param PDO $pdo
     * @return void
     * @throws Exception
     */
    private function executeScriptDeBase(): void
    {
        //Créer le schéma de base s'il n'y est pa déjà
        //  Lecture et exécution du schéma
        if (!file_exists(PDOAssistant::sqlFile)) {
            throw new Exception("Le fichier de schéma sqlFile est introuvable.");
        }

        $sql = file_get_contents(PDOAssistant::sqlFile);

        // SQLite permet d'exécuter plusieurs requêtes séparées par des points-virgules avec exec()
        $this->pdo->exec($sql);
    }
}

