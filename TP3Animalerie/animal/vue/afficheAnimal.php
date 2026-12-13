<?php
require_once __DIR__ . '/../modele/Animal.php';
function afficherAnimal(array $informations)
{
    ?>
    <h3>Catalogue de l'animalerie</h3>
    <table border="1">
        <tr>
            <th>Espèce</th>
            <th>Cout hors taxes</th>
            <th>Cout avec taxes</th>
            <th>Propriétaire</th>
        </tr>
        <?php
        $tab = $informations['animaux'];

        for ($i = 0; $i < count($tab); $i++) {
            $proprio = $tab[$i]->getIdProprio() === Animal::IDANIMALERIE ? 'Animalerie' : 'Client' . $tab[$i]->getIdProprio();
            echo "<tr>";
            echo "<td>  {$tab[$i]->getSorte()} </td>";
            echo "<td>  {$tab[$i]->getCout()} </td>";
            echo "<td>  {$tab[$i]->calculerCoutTTC()} </td>";
            echo "<td>  {$proprio} </td>";
            echo "</tr>";
        }
        ?>
    </table>

    <?php
}