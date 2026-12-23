<?php
// Exercice 7 : Boucles for
$nombre = 7;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Exercice 7 - Boucles for</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p><a href="index.php">Retour à l’accueil</a></p>
    <h1>Exercice 7 - Boucles for</h1>
    <section>
        <h2>Table de multiplication de <?= $nombre ?></h2>
        <?php
        for ($i = 1; $i <= 10; $i++) {
            echo "$nombre × $i = " . ($nombre * $i) . "<br>";
        }
        ?>
    </section>
    <section>
        <h2>Pyramide</h2>
        <pre><?php
        for ($ligne = 1; $ligne <= 6; $ligne++) {
            for ($etoile = 1; $etoile <= $ligne; $etoile++) {
                echo "*";
            }
            echo "\n";
        }
        ?></pre>
    </section>
</body>
</html>
