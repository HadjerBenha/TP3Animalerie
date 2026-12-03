<?php
declare(strict_types=1); // pour forcer un typage plus fort PHP 7+


// ROUTING Détermine l'action à faire en fonction de l'URI
// On enlève les paramètres
$url = $_Server['REQUEST_URI'] = explode('?', $_SERVER['REQUEST_URI']);//on enlève les paramètres
//on enleve la partie connue
$segments = explode('/', $url[0]);
array_shift($segments);// on enlève le segment vide au début
array_shift($segments);// on enlève l'index.php si pas de réécriture

// S'il n'y a qu'un seul segment on l'utilise comme action avec le contrôleur par défaut
// pour ça on insède un segment "default" lorsqu'il n'y a qu'un seul segment dans l'URL
if (count($segments) === 1) {
    array_unshift($segments, "default");
}

// on va rechercher les query params s'il y en a
$param = count($url) > 1 ? $url[1] : "";

switch (array_shift($segments)) { // shift retourne le premier item et le retire du tableau
    case "client":
        controleClient($segments, $param);
        break;
    case "animal":
        controleAnimal($segments, $param);
        break;
    default:
        controlInfo($segments, $param);
        break;
} // le bon controleur est dans le premier segment


/**
 * @param array $segments
 * @param array $url
 * @return array
 */
function controleClient(array $segments, string $param)
{
    require_once __DIR__ . "/../client/controleur/clientControleur.php";
    switch (array_shift($segments)) { // le bon endpoint est dans le second segment
        case '': // s'il n'y a pas d'URI, on affiche le site
        case 'affiche-tout':
            affiche($segments, $param);
            break;
        case 'affiche-ajoute-client-form':
            afficheAjouteForm($segments, $param);
            break;
        case 'enregistre-client':
            enregistreInfo($segments, $param);
            break;
    }
}

function controleAnimal(array $segments, string $param)
{
    require_once __DIR__ . "/../animal/controleur/animalControleur.php";
    switch (array_shift($segments)) { // le bon endpoint est dans le second segemtn
        case '': // s'il n'y a pas d'URI, on affiche le site
        case 'affiche-tout':
            afficheBonbon([]);
            break;
        case 'affiche-ajoute-animal-form':
            afficheAjouteBonbonForm([]);
            break;
        case 'enregistre-animal':
            enregistreBonbon([]);
            break;
    }
}


