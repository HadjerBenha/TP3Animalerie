<?php

function afficheInfo(array $informations)
{
    ?>
    <h2>Liste des informations</h2>
    <ul>
        <?php
        $tab = $informations['infos'];
        for ($i = 0; $i < count($tab); $i++) {
            echo "<li>  {$tab[$i]} </li>";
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


