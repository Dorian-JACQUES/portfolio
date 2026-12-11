<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>salaire</title>
</head>
<body>
    <center>
        <h1> Exercice salaire </h1>

        <form method="post">
        Heures par jour : <br>
        <input type="text" name="nbh"><br>
        Jours par tarif : <br>
        <input type="text" name="nbj"><br>
        Tarif  Horaire : <br>
        <input type="text" name="th"><br>
        bénifice mensuel : <br>
        <input type="text" name="benef"><br>
        Pourcentage : <br>
        <input type="text" name="pourcent"><br>

        <input type="submit" name="Calculer" value="Calculer">
        </form>

    <?php
    if (isset($_POST["Calculer"])){
        //récupération des variables
        $nbh = $_POST["nbh"];
        $nbj = $_POST["nbj"];
        $th = $_POST["th"];
        $benef = $_POST["benef"];
        $pourcent = $_POST["pourcent"];

        //Les calculs
        $salaire = $nbh * $nbj * $th * $benef * $pourcent /100;
        printf("<br>Le salaire mensuel est :%.2f euros", $salaire);
    }
    ?>

    </center>
</body>
</html>