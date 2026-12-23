<?php
// Exercice 4 : Types et conversions
$entier = 42;
$chaine = "42";
$decimal = 15.8;
$vrai = true;
$faux = false;
$vide = null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Exercice 4 - Types et conversions</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p><a href="index.php">Retour à l’accueil</a></p>
    <h1>Exercice 4 - Types et conversions</h1>
    <h2>Types et valeurs</h2>
    <pre><?php var_dump($entier, $chaine, $decimal, $vrai, $faux, $vide); ?></pre>

    <h2>Conversions</h2>
    <pre><?php
    echo '(int) "42" : ';   var_dump((int) $chaine);
    echo '(int) 15.8 : ';   var_dump((int) $decimal);
    echo '(string) 42 : ';  var_dump((string) $entier);
    ?></pre>

    <h2>true et false : echo puis var_dump</h2>
    <pre><?php
    echo "echo true : [";  echo $vrai; echo "]\n";
    echo "echo false : ["; echo $faux; echo "]\n";
    var_dump($vrai, $faux);
    ?></pre>

    <h2>Conversion en booléen</h2>
    <pre><?php
    echo '(bool) 0 : ';     var_dump((bool) 0);
    echo '(bool) "0" : ';   var_dump((bool) "0");
    echo '(bool) "PHP" : '; var_dump((bool) "PHP");
    echo '(bool) [] : ';    var_dump((bool) []);
    ?></pre>
</body>
</html>
