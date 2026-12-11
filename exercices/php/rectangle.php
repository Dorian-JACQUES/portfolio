<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rectangle</title>
</head>
<body>
    <center>
        <h1> Exercice Rectangle </h1>

        <form method="post">
        La longeur : <br>
        <input type="text" name="lg"><br>
        La largeur : <br>
        <input type="text" name="lr"><br>

        <input type="submit" name="Calculer" value="Calculer">
        </form>

    <?php
    if (isset($_POST["Calculer"])){
        //récupération des variables
        $lg = $_POST["lg"];
        $lr = $_POST["lr"];

        //Les calculs
        $s = $lg * $lr ;
        $p = 2 * ($lg * $lr) ;
        printf("<br>La surface est :%.2f.", $s);
        printf("<br>Le perimètre est :%.2f.", $p);
    }
    ?>

    </center>
</body>
</html>