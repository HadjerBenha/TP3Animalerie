<?php

function afficherBonbon(array $informations)
{
    ?>
    <h2>Liste des Bonbons</h2>
    <ul>
        <?php
        $tab = $informations['bonbons'];
        for ($i = 0; $i < count($tab); $i++) {
            echo "<li>  {$tab[$i]->getNom()} vaut {$tab[$i]->getCout()} </li>";
        }
        ?>
    </ul>

    <?php
}