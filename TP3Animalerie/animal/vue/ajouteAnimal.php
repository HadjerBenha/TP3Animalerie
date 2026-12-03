<?php
function afficheAjouteBonbonView(array $informations)
{
    ?>
        <h3> Saisissez les informations pour le nouveau bonbon.</h3>
    <form action="/index.php/bonbon/enregistre-bonbon" method="post">

<!--         erreur de bd : -->
        <?php if (array_key_exists('erreur-bd',$informations)) {
            echo "<span style='color:red'>{$informations['erreur-bd']}</span><br>";
        } ?>

        <label for="nom">Nom :</label>
        <?php if (array_key_exists('erreur-nom',$informations)) {
            echo "<span style='color:red'>{$informations['erreur-nom']}</span><br>";
        } ?>
        <input type="text" name="nom" placeholder="nom"
               value="<?= array_key_exists('vieuxNom', $informations) ? $informations['vieuxNom'] : ""; ?>"> </br>

        <label for="cout">cout :</label>
        <?php if (array_key_exists('erreur-cout',$informations)) {
            echo "<span style='color:red'>{$informations['erreur-cout']}</span><br>";
        } ?>
        <input type="text" name="cout" placeholder="1.99"
               value=<?= array_key_exists('vieuxCout', $informations) ? $informations['vieuxCout'] : "" ?>
        ><br>



        <button type="submit" name="ajoute">Ajouter</button>
        <button type="submit" name="annule">Annuler</button>
    </form>
    <script src="../../client/vue/js/valide.js" defer></script>
    <?php
}

