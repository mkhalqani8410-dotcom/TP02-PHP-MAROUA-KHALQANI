<?php
// Exercice 9 : Tableaux associatifs
$notes = [
    "Amine" => 12,
    "Sara" => 16,
    "Youssef" => 8,
    "Lina" => 14,
    "Adam" => 10
];

$somme = 0;
$nbValides = 0;
$meilleureNote = -1;
$meilleurEtudiant = "";

foreach ($notes as $etudiant => $note) {
    $somme += $note;
    if ($note >= 10) {
        $nbValides++;
    }
    if ($note > $meilleureNote) {
        $meilleureNote = $note;
        $meilleurEtudiant = $etudiant;
    }
}
$moyenne = $somme / count($notes);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Exercice 9 - Tableaux associatifs</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p><a href="index.php">Retour à l’accueil</a></p>
    <h1>Exercice 9 - Tableaux associatifs</h1>
    <table>
        <tr><th>Étudiant</th><th>Note</th><th>Résultat</th></tr>
        <?php foreach ($notes as $etudiant => $note): ?>
        <tr>
            <td><?= $etudiant ?></td>
            <td><?= $note ?></td>
            <td><?= $note >= 10 ? "Validé" : "Non validé" ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <p>Somme : <?= $somme ?></p>
    <p>Moyenne : <?= $moyenne ?></p>
    <p>Étudiants validés : <?= $nbValides ?></p>
    <p>Meilleure note : <?= $meilleurEtudiant ?> (<?= $meilleureNote ?>)</p>
</body>
</html>
