<?php
// Traitement du formulaire GET
$message = "Veuillez d'abord remplir et envoyer le formulaire.";

if (isset($_GET["nom"], $_GET["prenom"], $_GET["groupe"])
    && is_string($_GET["nom"]) && is_string($_GET["prenom"]) && is_string($_GET["groupe"])) {
    $nom = trim($_GET["nom"]);
    $prenom = trim($_GET["prenom"]);
    $groupe = trim($_GET["groupe"]);

    if ($nom === "" || $prenom === "" || $groupe === "") {
        $message = "Tous les champs sont obligatoires.";
    } else {
        $message = "Bienvenue $prenom $nom, groupe $groupe.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Résultat GET</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p><a href="index.php">Retour à l’accueil</a></p>
    <h1>Résultat GET</h1>
    <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <p><a href="ex10_get.html">Retour au formulaire</a></p>
</body>
</html>
