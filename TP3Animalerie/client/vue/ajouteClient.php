<?php
function afficheAjouteClientview(array $informations)
{
    ?>
    <form action="/index.php/client/ajout-client"
          method="post">

        <label for="nom">Nom</label><br>
        <input type="text" name="nom" placeholder="nom_client"
               value=<?= array_key_exists('viewNom', $informations) ? $informations['viewNom'] : "" ?>
        ><br>
        <?php if (array_key_exists('erreur',$informations)) {
            echo "<span style='color:red'>{$informations['erreur-nom']}</span><br>";
        } ?>


        <label for="montantTotal">Montant :</label>
        <?php if (array_key_exists('erreur-montant',$informations)) {
            echo "<span style='color:red'>{$informations['erreur-montant']}</span><br>";
        } ?>
        <input type="text" name="montant_client" placeholder="275.99"
               value=<?= array_key_exists('viewMontant', $informations) ? $informations['vieuwMontant'] : "" ?>
        ><br>

        <button type="submit" name="ajoute">Ajouter</button>
        <button type="submit" name="annule">Annuler</button>
    </form>
    <script src="js/valide.js" defer></script>
    <?php
}

