<?php
function afficheAjouteInfoView(array $informations)
{
    ?>
    <form action="/index.php/info/enregistre-info"
          method="post">

        <label for="info">Nouvelle information</label><br>
        <input type="text" name="info" placeholder="info"
               value=<?= array_key_exists('oldValue', $informations) ? $informations['oldValue'] : "" ?>
        ><br>
        <?php if (array_key_exists('erreur',$informations)) {
            echo "<span style='color:red'>{$informations['erreur']}</span><br>";
        } ?>
        <button type="submit" name="ajoute">Ajouter</button>
        <button type="submit" name="annule">Annuler</button>
    </form>
    <script src="js/valide.js" defer></script>
    <?php
}

