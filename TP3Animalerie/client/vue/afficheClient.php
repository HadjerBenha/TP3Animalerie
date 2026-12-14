<?php

function afficheClient(array $informations)
{
    ?>
    <h2>Liste des clients</h2>
    <ul>
        <?php
        $tab = $informations['clients'];
        for ($i = 0; $i < totalAPaye($tab); $i++) {
            echo "<li>  {$tab[$i]->getNom()} vaut {$tab[$i]->get} </li>";
        }
        ?>
    </ul>

    <a href="http://localhost:81/index.php/info/affiche-ajoute-info-form">ajouter une information</a></br>
    <a href="http://localhost:81/index.php/info/affiche-tout">afficher les informations</a>
<!--    ou-->
    <button onclick="window.location.href='http://localhost:81/index.php/info/affiche-ajoute-info-form'">ajouter une information
    </button>


    <?php
}


