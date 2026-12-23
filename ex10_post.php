<?php
// Traitement du formulaire POST
$message = "Veuillez d'abord remplir et envoyer le formulaire.";

if (isset($_POST["nom"], $_POST["prenom"], $_POST["groupe"])
    && is_string($_POST["nom"]) && is_string($_POST["prenom"]) && is_string($_POST["groupe"])) {
    $nom = trim($_POST["nom"]);
    $prenom = trim($_POST["prenom"]);
    $groupe = trim($_POST["groupe"]);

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
    <title>Résultat POST</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p><a href="index.php">Retour à l’accueil</a></p>
    <h1>Résultat POST</h1>
    <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <p><a href="ex10_post.html">Retour au formulaire</a></p>
</body>
</html>
