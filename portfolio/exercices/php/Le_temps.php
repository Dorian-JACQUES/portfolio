<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Le temps</title>
</head>
<body>
    <center>
        <h1> Exercice Temps </h1>

        <form method="post">
        Les heure : <br>
        <input type="text" name="h"><br>
        Les minute : <br>
        <input type="text" name="m"><br>
        Les seconde : <br>
        <input type="text" name="s"><br>

        <input type="submit" name="Calculer" value="Calculer">
        </form>

    <?php
    if (isset($_POST["Calculer"])){
        //récupération des variables
        $h = $_POST["h"];
        $m = $_POST["m"];
        $s = $_POST["s"];

        //Les calculs
        $t = $h * 3600 + $m * 60 + $s;
        printf("<br>Le temps total est :%.d secondes", $t);
    }
    ?>

    </center>
</body>
</html>