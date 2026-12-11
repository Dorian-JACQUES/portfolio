<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<center>
<h1>Occurence</h1>

</head>
<body>

<?php
// Exercice 1 : nombre d'occurrences d'une valeur dans un tableau (PHP)
$tab = array(4, 7, 2, 7, 9, 1, 7, 3, 5, 2);

// afficher le tableau
echo "Tableau : ";
for ($i = 0; $i < 10; $i++) {
    echo $tab[$i] . " ";
}
?>

<form method="post">
    donner la valeur a rechercher : <input type="number" name="valeur" required>
    <input type="submit" value="Valider">
</form>

<?php
if (isset($_POST['valeur'])) {
    $valeur = $_POST['valeur'];

    // compter le nombre d'occurences avec une boucle
    $occ = 0;
    for ($i = 0; $i < 10; $i++) {
        if ($tab[$i] == $valeur) {
            $occ++;
        }
    }

    // afficher le nombre d'occurences
    echo "Nombre d'occurences de $valeur : $occ";
}
?>
</body>