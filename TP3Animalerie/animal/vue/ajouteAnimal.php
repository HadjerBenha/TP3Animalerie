<?php
require_once __DIR__ . "/../modele/Animal.php";
function creerAnimalView(array $informations)

{
    ?>
        <h3> Saisissez les informations pour le nouvel animal</h3>
    <form action="/index.php/animal/enregistre-animal" method="post">

<!--         erreur de bd : -->
        <?php if (array_key_exists('erreur-bd',$informations)) {
            echo "<span style='color:red'>{$informations['erreur-bd']}</span><br>";
        } ?>

        <label for="sorte">Espèce :</label>
        <?php if (array_key_exists('erreur-sorte',$informations)) {
            echo "<span style='color:red'>{$informations['erreur-sorte']}</span><br>";
        } ?>
        <input  name="sorte" id="sorte"
               value="<?= array_key_exists('vieuxSorte', $informations) ? $informations['vieuxSorte'] : ''; ?>"> <br>

        <label for="nombre">Nombre :</label>
        <?php if (array_key_exists('erreur-nombre',$informations)) {
            echo "<span style='color:red'>{$informations['erreur-nombre']}</span><br>";
        } ?>
        <input type="number" name="nombre" id="nombre" min="1" max="10" placeholder="1"
               value="<?= array_key_exists('vieuxNombre', $informations) ? $informations['vieuxNombre'] : '' ?>"
        ><br>



        <button type="submit" name="ajoute">Ajouter</button>
        <a href="/index.php/animal/affiche-tout">Annuler</a>
    </form>
    <?php
}

