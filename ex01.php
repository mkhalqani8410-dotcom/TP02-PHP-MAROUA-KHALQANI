<?php
// Exercice 1 : Affichage PHP
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Exercice 1 - Affichage PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p><a href="index.php">Retour à l’accueil</a></p>
    <h1>Exercice 1 - Affichage PHP</h1>
    <?php
    // Commentaire sur une ligne : message de bienvenue
    echo "<p>Bienvenue dans mon TP PHP</p>";

    /*
       Commentaire sur plusieurs lignes :
       affichage d'une identité fictive et du groupe.
    */
    echo "<p>Nom : Alami</p>";
    echo "<p>Prénom : Yassine</p>";
    echo "<p>Groupe : G1</p>";
    ?>
    <p><?= "Fin du premier exercice." ?></p>
</body>
</html>
