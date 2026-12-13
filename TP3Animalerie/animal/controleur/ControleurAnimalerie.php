<?php

require_once __DIR__ . '/../modele/Animal.php';
require_once __DIR__ . '/../modele/SiteAnimal.php';

function afficheAnimaux(): void
{
    require_once __DIR__ . '/../../vueCommune/templateAnimalerie.php';
    require_once __DIR__ . '/../vue/afficheAnimal.php';
    templateAnimalerie('afficherAnimal', prepareInformationsPourAfficherTousLesAnimaux());
}

function afficheAjouteAnimalForm(array $informations = []): void
{
    require_once __DIR__ . '/../../vueCommune/templateAnimalerie.php';
    require_once __DIR__ . '/../vue/ajouteAnimal.php';

    templateAnimalerie('creerAnimalView', prepareInformationsDeBase($informations));
}

function creerAnimaux(): void
{
    $fonctionAppelee = 'afficheAnimaux';

    $informations = [];

    if (isset($_POST['ajoute']) && isset($_POST['sorte']) && isset($_POST['nombre'])) {
        //on récupère l'informtion du formulaire
        $informations['vieuxSorte'] = (string)$_POST['sorte'];
        $informations['vieuxNombre'] = (string)$_POST['nombre'];

        //on valide l'information
        $messagesErreur = [];
        $erreurSorte = Animal::validerSorte($informations['vieuxSorte']);
        if ($erreurSorte != null) {
            $messagesErreur += $erreurSorte;
        }

        if (!is_numeric($informations['vieuxNombre'])) {
            $messagesErreur['nombre'] = "Le nombre d'animaux doit être entre1 et 10";
        } else {
            $erreurNombre = SiteAnimal::valideNombre((int)$informations['vieuxNombre']);
            if ($erreurNombre != null) {
                $messagesErreur += $erreurNombre;

            }
        }

        if (empty($messagesErreur)) {
            $siteAnimal = new SiteAnimal();
            $sorte = strtolower(trim($informations['vieuxSorte']));
            for ($i = 0; $i < (int)$informations['vieuxNombre']; $i++) {
                $cout = randomPrixAnimal();

                $erreurCout = Animal::validerCout($cout);
                if ($erreurCout != null) {
                    $informations['erreur-bd'] = $erreurCout['cout'];
                    $fonctionAppelee = 'afficheAjouteAnimalForm';
                    break;
                }

                $reponse = $siteAnimal->creeAnimal($sorte, $cout);

                if (array_key_exists("message",  $reponse) && $reponse['message'] != null) {
                    $informations['erreur-bd']  = $reponse['message'];
                    $fonctionAppelee = 'afficheAjouteAnimalForm';
                    break;
                }
            }
        } else {
            //En cas d'erreur, on remet l'information saisie dans le formulaire
            //pour demander à l'utilisateur de les corriger
            if (isset($messagesErreur['sorte'])) {
                $informations['erreur-sorte'] = $messagesErreur['sorte'];
            }
            if (isset ($messagesErreur['nombre'])) {
                $informations['erreur-nombre'] = $messagesErreur['nombre'];
            }
            $fonctionAppelee = 'afficheAjouteAnimalForm'; // on change la fonction à appeler
        }
    }

    $fonctionAppelee($informations);
}

function prepareInformationsPourAfficherTousLesAnimaux()
{
    $siteAnimal = new SiteAnimal();
    $informations = [];
    $informations["animaux"] = $siteAnimal->retrouveToutLesAnimaux();

    return prepareInformationsDeBase($informations);
}

/**
 * prepare les informations utiles pour toutes les pages du site
 * @param array $informations le tableau à complété
 * @return array le tableau complété
 */
function prepareInformationsDeBase(array $informations): array
{
    $informations['titre'] = "Animalerie";
    return $informations;
}


function randomPrixAnimal(): float
{

    return mt_rand(0, 500000) / 100;
}
