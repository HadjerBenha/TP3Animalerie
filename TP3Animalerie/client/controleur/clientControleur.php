<?php

// éléments nécessaires au fonctionnement du site
require_once __DIR__ . '/../modele/SiteClient.php';
require_once __DIR__ . '/../modele/SiteInfoBD.php';


//Récupération du modèle avec la session.
function prepareDonnees()
{
    $modele = chargeModele();
    //préparation des infos à afficher
    $informations['titre'] = "Site de pratique PHP";
    $informations['modele'] = $modele;
    $informations['date'] = date('d/m/Y');
    return $informations;
}




/** Affichage de la vue principale
 * @param $modele les données/informations pour la vue
 * @return void
 */
function affiche(?array $segments, ?string $param): void
{
    // on affiche la vue
    require_once __DIR__ . '/../vue/templateInfo.php';
    require_once __DIR__ . '/../vue/afficheClient.php'; // on l'inclut uniquement si nécessaire
    template('afficheInfo', prepareInformationsPourAfficherToutesLesInfo());
}

/**
 * Affiche le formaulaire qui permettra de saisir une nouvelle information
 * @param $informations les infos pour la vue
 * @return void
 */
function afficheAjouteForm(array $segments, string $param, bool $erreur = false): void
{
    require_once __DIR__ . '/../vue/templateInfo.php';
    require_once __DIR__ . '/../vue/ajouteClient.php';// on l'inclut uniquement si nécessaire
    if (!$erreur) {
        // on affiche la vue qui permet d'ajouter une nouvelle information
        template('afficheAjouteInfoView', prepareInformationsPourAfficherToutesLesInfo());
    } else {
        template('afficheAjouteInfoView', $segments);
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
    $siteInfo = new SiteInfoBD();

    if (isset($_POST['ajoute']) && isset($_POST['client'])) {
        //on récupère l'informtion du formulaire
        $informations['oldValue'] = $_POST['client'];

        //on valide l'information
        if (valideInfo($informations['oldValue'])) {

            //si valide on l'ajoute dans le modele et on affiche le tout
            $reponse = $siteInfo->ajouteInfo($_POST['client']);
            if ($reponse != null
                && array_key_exists("message", $reponse)
                && $reponse['message'] != null) {

                $informations['erreur'] = $reponse['message'];
            }
            affiche(null, null);
        } else {
            //En cas d'erreur, on remet l'information saisie dans le formulaire
            //pour demander à l'utilisateur de les corriger
            $informations['erreur'] = "information trop courte";
            afficheAjouteForm(prepareInformationsDeBase($informations), "", true);
        }
    } else if (isset($_POST['annule'])) {
        affiche(null, null);
    }
}

function chargeModele(): array
{
    $siteInfoBD = new SiteInfoBD();
    return $siteInfoBD->getInfo();
}

//Récupération du modèle avec la session.
function prepareInformationsPourAfficherToutesLesInfo()
{
    $siteInfo = new SiteInfoBD();
    $informations = [];
    $informations["infos"] = $siteInfo->getInfo();

    return prepareInformationsDeBase($informations); //on complète
}

/**
 * prepare les informations utiles pour toutes les pages du site
 * @param array $informations le tableau à complété
 * @return array le tableau complété
 */
function prepareInformationsDeBase(array $informations): array
{
    $informations['titre'] = "Site client de pratique PHP";
    $informations['date'] = date('d/m/Y');
    return $informations;
}







