<?php
// Exercice 6 : Switch et date
// Mois courant du serveur (tests précédents : 1, 3, 12, 15)
$numeroMois = (int) date("m");

switch ($numeroMois) {
    case 1:
        $mois = "Janvier";
        break;
    case 2:
        $mois = "Février";
        break;
    case 3:
        $mois = "Mars";
        break;
    case 4:
        $mois = "Avril";
        break;
    case 5:
        $mois = "Mai";
        break;
    case 6:
        $mois = "Juin";
        break;
    case 7:
        $mois = "Juillet";
        break;
    case 8:
        $mois = "Août";
        break;
    case 9:
        $mois = "Septembre";
        break;
    case 10:
        $mois = "Octobre";
        break;
    case 11:
        $mois = "Novembre";
        break;
    case 12:
        $mois = "Décembre";
        break;
    default:
        $mois = "Numéro de mois invalide";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Exercice 6 - Switch et date</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p><a href="index.php">Retour à l’accueil</a></p>
    <h1>Exercice 6 - Switch et date</h1>
    <p>Numéro : <?= $numeroMois ?></p>
    <p>Mois : <strong><?= $mois ?></strong></p>
</body>
</html>
