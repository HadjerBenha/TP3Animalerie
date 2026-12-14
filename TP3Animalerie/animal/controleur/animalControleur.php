<?php

require_once __DIR__ . '/../modele/SiteAnimal.php';

function afficheBonbon(): void
{
    require_once __DIR__ . '/../vue/templateBonbon.php';
    require_once __DIR__ . '/../vue/afficheAnimal.php'; // on l'inclut uniquement si nécessaire
    template('afficherBonbon', prepareInformationsPourAfficherTousLesBonbons());
}

function afficheAjouteBonbonForm(array $informations): void
{
    require_once __DIR__ . '/../vue/templateBonbon.php';
    require_once __DIR__ . '/../vue/ajouteAnimal.php'; // on l'inclut uniquement si nécessaire

    template('afficheAjouteBonbonView', prepareInformationsDeBase($informations));
}

function enregistreBonbon(): void
{
    $fonctionAppelee = 'afficheBonbon'; // par défaut
    $informations = [];

    if (isset($_POST['ajoute']) && isset($_POST['nom'])) {
        //on récupère l'informtion du formulaire
        $informations['vieuxNom'] = $_POST['nom'];
        $informations['vieuxCout'] = $_POST['cout'];

        //on valide l'information
        $messagesErreur = SiteAnimal::valideBonbon((string)$_POST['nom'], (float)$_POST['cout']);
        if ($messagesErreur == null) { //si valide on l'ajoute dans le modele et on affiche le tout
            $siteBonbon = new SiteAnimal();
            $reponse = $siteBonbon->creeBonbon($_POST['nom'], $_POST['cout']);
            // $reponse est un tableau associatif qui peut avoir 2 clés exaustives : message ou resultat.
            // si c'est message il y a une erreur avec la BD.
            // si c'est resultat la requête a bien fonctionnée.
            if (!$reponse != null
                && array_key_exists("message", $reponse)
                && $reponse['message'] != null) {

                $informations['erreur-bd'] = $reponse['message'];
                $fonctionAppelee = 'afficheAjouteBonbonForm'; // on change la fonction à appeler
            }
        } else {
            //En cas d'erreur, on remet l'information saisie dans le formulaire
            //pour demander à l'utilisateur de les corriger
            if (isset($messagesErreur['nom'])) {
                $informations['erreur-nom'] = $messagesErreur['nom'];
            }
            if (isset ($messagesErreur['cout'])) {
                $informations['erreur-cout'] = $messagesErreur['cout'];
            }
            $fonctionAppelee = 'afficheAjouteBonbonForm'; // on change la fonction à appeler
        }
    }

    $fonctionAppelee($informations); //on appelle l'une des 2 fonctions selon qu'il y ait des erreurs ou non.
    // On pourrait aussi faire un if else
}

//Récupération du modèle avec la session.
function prepareInformationsPourAfficherTousLesBonbons()
{
    $siteBonbon = new SiteAnimal();
    $informations = [];
    $informations["bonbons"] = $siteBonbon->retrouveToutBonbons();

    return prepareInformationsDeBase($informations); //on complète
}

/**
 * prepare les informations utiles pour toutes les pages du site
 * @param array $informations le tableau à complété
 * @return array le tableau complété
 */
function prepareInformationsDeBase(array $informations): array
{
    $informations['titre'] = "Site de bonbons du formatif 10 PHP";
    $informations['nom'] = "Dominique Audet";
    return $informations;
}