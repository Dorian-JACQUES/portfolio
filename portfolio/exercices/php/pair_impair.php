<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pair_impair</title>
</head>
<body>
    <center>
        <h1> pair_impair </h1>

        <form method="post">
        Donner un nombre entier : <br>
        <input type="text" name="nb"><br>

        <input type="submit" name="Tester" value="Calculer">
        </form>
    
    <?php
    if (isset($_POST["Tester"])){
        //récupération des variables
        $nb = $_POST["nb"];

        //Les calculs
        if ($nb % 2 == 0) {
            echo"Votre nombre pair.";
        } else {
            echo"Votre nombre impair.";
        }

    }
    ?>
    </center>
    
</body>
</html>