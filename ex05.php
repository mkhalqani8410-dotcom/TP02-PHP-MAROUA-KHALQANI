<?php
// Exercice 5 : Conditions
$moyenne = 14; // Valeurs à tester : -1, 9, 10, 12, 14, 16, 21

if ($moyenne < 0 || $moyenne > 20) {
    $message = "Note invalide";
} elseif ($moyenne < 10) {
    $message = "Non validé";
} elseif ($moyenne < 12) {
    $message = "Passable";
} elseif ($moyenne < 14) {
    $message = "Assez bien";
} elseif ($moyenne < 16) {
    $message = "Bien";
} else {
    $message = "Très bien";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Exercice 5 - Conditions</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p><a href="index.php">Retour à l’accueil</a></p>
    <h1>Exercice 5 - Conditions</h1>
    <p>Moyenne : <?= $moyenne ?></p>
    <p><strong><?= $message ?></strong></p>
</body>
</html>
