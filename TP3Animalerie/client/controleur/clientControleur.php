<?php

// éléments nécessaires au fonctionnement du site
require_once __DIR__ . '/../modele/SiteClient.php';

//Récupération du modèle avec la session.
function chargeModele():array
{
    $siteClient = new SiteClient();
    //recupere clients  depuis Bd
    return  $siteClient->retrouveToutClient();
}

/** Affichage de la vue principale
 * @param $modele les données/informations pour la vue
 * @return void
 */
function affiche(?array $segments, ?string $param): void
{
    // on affiche la vue
    require_once __DIR__ . '/../vueCommune/templateAnimal.php';
    require_once __DIR__ . '/../vue/afficheClient.php'; // on l'inclut uniquement si nécessaire
    templateAnimalerie('afficheClients', prepareInformationsPourAfficherTousLesClients());
}

/**
 * Affiche le formaulaire qui permettra de saisir une nouvelle information
 * @param $informations les infos pour la vue
 * @return void
 */
function afficheAjouteForm(array $segments, string $param, bool $erreur = false): void
{
    require_once __DIR__ . '/../vueCommune/templateAnimal.php';
    require_once __DIR__ . '/../vue/ajouteClient.php';// on l'inclut uniquement si nécessaire
    if (!$erreur) {
        // on affiche la vue qui permet d'ajouter une nouvelle information
        templateAnimalerie('afficheAjouteClientsView', prepareInformationsDeBase());
    } else {
        templateAnimalerie('afficheAjouteClientviewView', prepareInformationsDeBase($segments));
    }
}


/** Récupère les informations du formulaire puis les valide et finalement
 * ajoute la nouvelle information dans le modèle.
 * Relance le formulaire d'ajout si les informations sont invalides.
 * @param $modele Les données du site ou mettre la nouvelle information
 * @return void
 */
function enregistreInfo(array $segments, ?string $param): void
{

    if (isset($_POST['annule'])) {
        affiche(null, null);
        return;
    }

    $siteClient = new SiteClient();


    if (isset($_POST['ajoute'])) {

        // 2. On récupère les données saisies par l'utilisateur

        $nomSaisi = isset($_POST['nom_client']) ? trim($_POST['nom_client']) : '';
        $montantSaisi = isset($_POST['montant_client']) ? (float)$_POST['montant_client'] : 0.0;

        // On sauvegarde des valeurs
        $informations['oldValue']['nom'] = $nomSaisi;
        $informations['oldValue']['montantTotal'] = $montantSaisi;

        // méthode de validation de SiteClient

        $erreurs = $siteClient->valideClient($nomSaisi, $montantSaisi);

        if ($erreurs === null) {
            // verification +creation
            $siteClient->creeClient($nomSaisi, $montantSaisi);

            //On affiche la liste des clients
            affiche(null, null);
        } else {
            // messages erreurs
            $informations['erreurs_validation'] = $erreurs;

            afficheAjouteForm($informations, "", true);
        }
    }
}




function prepareInformationsPourAfficherTousLesClients():array
{

    $informations = [];
    $informations["clients"] = chargeModele();

    return prepareInformationsDeBase($informations);
}


function prepareInformationsDeBase(array $informations): array
{
    $informations['titre'] = "Site client";
    $informations['date'] = date('d/m/Y');
    return $informations;
}







