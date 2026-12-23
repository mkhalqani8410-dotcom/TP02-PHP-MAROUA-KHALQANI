<?php
// Exercice 8 : Contrôle des itérations
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Exercice 8 - Contrôle des itérations</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p><a href="index.php">Retour à l’accueil</a></p>
    <h1>Exercice 8 - Contrôle des itérations</h1>
    <h2>Partie 1 : nombres pairs</h2>
    <p><?php
    $i = 0;
    while ($i <= 20) {
        echo $i == 10 ? "<strong>$i</strong> " : "$i ";
        $i += 2;
    }
    ?></p>

    <h2>Partie 2 : while et do-while</h2>
    <?php
    $compteur = 5;
    $executionsWhile = 0;
    while ($compteur < 5) {
        $executionsWhile++;
        $compteur++;
    }

    $compteur = 5; // réinitialisation
    $executionsDoWhile = 0;
    do {
        $executionsDoWhile++;
        $compteur++;
    } while ($compteur < 5);
    ?>
    <p>while : <?= $executionsWhile ?> exécution</p>
    <p>do-while : <?= $executionsDoWhile ?> exécution</p>

    <h2>Partie 3 : continue et break</h2>
    <p><?php
    for ($n = 1; $n <= 20; $n++) {
        if ($n == 16) {
            break;
        }
        if ($n % 3 == 0) {
            continue;
        }
        echo "$n ";
    }
    ?></p>
</body>
</html>
