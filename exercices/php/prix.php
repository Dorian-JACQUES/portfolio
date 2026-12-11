<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Exercice 2 - Prix</title>
</head>
<body>
<center>
    <h1>Exercice 2 : Prix</h1>

    <form method="post">
        Donner les 10 prix séparés par (;) : <br>
        <input type="text" name="tabPrix"> <br>
        <input type="submit" name="Valider" value="Valider">
    </form>

    <?php
    if (isset($_POST['Valider'])) {
        $tabprix = explode(";", $_POST['tabPrix']);

        $somme = 0;
        $prixmin = $tabprix[0];
        $prixmax = $tabprix[0];
        for ($i = 0; $i < 10; $i++) {
            if ($tabprix[$i] < $prixmin) {
                $prixmin = $tabprix[$i];
            }
            if ($tabprix[$i] > $prixmax) {
                $prixmax = $tabprix[$i];
            }
            $somme = $somme + $tabprix[$i];
        }
        $moy = $somme / 10;
        $mediane = ($prixmin + $prixmax) / 2;
        printf("Le prix min est de : %f <br>", $prixmin);
        printf("Le prix max est de : %f <br>", $prixmax);
        printf("La moyenne des prix est de : %f <br>", $moy);
        printf("La mediane des prix est de : %f <br>", $mediane);
    }
    ?>
</center>
</body>
</html>