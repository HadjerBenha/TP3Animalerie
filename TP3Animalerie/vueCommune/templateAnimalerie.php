<?php
function templateAnimalerie(callable $corps, array $donnees){

    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title> <?= $donnees['titre'] ?></title>
    </head>
    <body>
    <h1>
        <header><?= $donnees['titre'] ?></header>
    </h1>

    <?= $corps($donnees) ?>

    <!--    pied de page-->
    <footer>Cégep limoilou TP3 Animalerie </br>
        <?= $donnees['titre'] ?></br>

        <a href="http://localhost:81/index.php/animal/affiche-animal">Liste des animaux  </a></br>
        <a href="http://localhost:81/index.php/animal/affiche-ajoute-animal-form">Ajouter un animal</a></br>
        <a href="http://localhost:81/index.php/client/affiche-client">affichage client </a></br>
        <a href="http://localhost:81/index.php/client/ajout-client">Ajout client</a></br>
    </footer>

    </body>
    </html>


    <?php
}