<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>moyenne</title>
</head>
<body>
    <center>
        <h1>Exercice Moyenne des notes</h1>

        <form method="post">
        la première notes : <br>
        <input type="text" name="n1"><br>
        la deuxième notes : <br>
        <input type="text" name="n2"><br>
        la troisième notes : <br>
        <input type="text" name="n3"><br>

        <input type="submit" name="Calculer" value="Calculer">

        </form>
    <?php
    if (isset($_POST["Calculer"])){
        //récupération des variables
        $n1 = $_POST["n1"];
        $n2 = $_POST["n2"];
        $n3 = $_POST["n3"];
        //Les calculs
        $s = $n1 + $n2 + $n3 ;
        $m = $s / 3 ;
        printf("<br><br>La moyenne des notes est :%.2f / 20.", $m);
    }
    ?>

    </center>
</body>
</html>