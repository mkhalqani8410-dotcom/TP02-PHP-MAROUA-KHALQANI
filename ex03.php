<?php
// Exercice 3 : Constantes et calculs
define("TAUX_TVA", 20);
define("DEVISE", "MAD");

$prixUnitaireHT = 60;
$quantite = 3;

$totalHT = $prixUnitaireHT * $quantite;
$montantTVA = $totalHT * TAUX_TVA / 100;
$totalTTC = $totalHT + $montantTVA;

$fraisLivraison = 15;
$montantFinal = $totalTTC;
$montantFinal += $fraisLivraison;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Exercice 3 - Constantes et calculs</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p><a href="index.php">Retour à l’accueil</a></p>
    <h1>Exercice 3 - Constantes et calculs</h1>
    <ul>
        <li>Total HT : <?= $totalHT . " " . DEVISE ?></li>
        <li>TVA (<?= TAUX_TVA ?> %) : <?= $montantTVA . " " . DEVISE ?></li>
        <li>Total TTC : <?= $totalTTC . " " . DEVISE ?></li>
        <li>Livraison : <?= $fraisLivraison . " " . DEVISE ?></li>
        <li><strong>Montant final : <?= $montantFinal . " " . DEVISE ?></strong></li>
    </ul>
    <p>La constante TAUX_TVA <?= defined("TAUX_TVA") ? "existe" : "n'existe pas" ?>.</p>
</body>
</html>
