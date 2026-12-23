<?php
// Exercice 2 : Variables
$nom = "Alami";
$prenom = "Yassine";
$age = 20;
$formation = "Informatique";

// Concaténation avec . puis ajout avec .=
$presentation = "Je m'appelle " . $prenom . " " . $nom . ", j'ai " . $age . " ans et j'étudie en " . $formation . ". ";
$presentation .= "J'apprends PHP";

// PHP distingue les majuscules : deux variables différentes
$note = 12;
$Note = 16;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Exercice 2 - Variables</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p><a href="index.php">Retour à l’accueil</a></p>
    <h1>Exercice 2 - Variables</h1>
    <p><?= htmlspecialchars($presentation, ENT_QUOTES, 'UTF-8') ?></p>
    <p>$note = <?= $note ?></p>
    <p>$Note = <?= $Note ?></p>
</body>
</html>
