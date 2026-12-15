<?php

function afficheClient(array $informations)
{
    ?>
    <h2>Liste des clients</h2>
    <ul>
        <?php
        $tab = $informations['clients'];
        for ($i = 0; $i < count($tab); $i++) {
            echo "<li>  {$tab[$i]->getNom()} vaut {$tab[$i]->getTotalAPaye()}</li>";
        }
        ?>
    </ul>

    <a href="http://localhost:81/index.php/client/ajout-client">Ajouter un nouveau client</a><br>
    <a href="http://localhost:81/index.php/client/affiche-client">la liste des clients</a>

    <?php
}


