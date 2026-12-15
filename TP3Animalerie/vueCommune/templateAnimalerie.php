<?php
function templateAnimalerie(callable $corps, array $donnees)
{

    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title> <?= $donnees['titre'] ?></title>
        <link rel="stylesheet" href="/vueCommune/style.css">
    </head>
    <body>

    <header>
        <h1><?= $donnees['titre'] ?>  </h1>
    </header>

    <nav>
        <a href="http://localhost:81/index.php/animal/affiche-tout">Liste des animaux </a>
        <a href="http://localhost:81/index.php/animal/affiche-ajoute-animal-form">Ajouter un animal</a>
        <a href="http://localhost:81/index.php/client/affiche-tout">affichage client </a>
        <a href="http://localhost:81/index.php/client/affiche-ajoute-client-form">Ajout client</a>
    </nav>


    <main>
        <?= $corps($donnees) ?>
    </main>
    <!--    pied de page-->
    <footer>Cégep limoilou TP3 Animalerie </br>
        <?= $donnees['titre'] ?></br>


    </footer>

    </body>
    </html>


    <?php
}