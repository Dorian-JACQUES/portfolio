<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>equation</title>
</head>
<body>
    <center>
        <h1> Exercice Equation Premier degré </h1>
        <form method="post">

            Premier coeff : <br>
            <input type="text" name="a"><br>

            Second coeff : <br>
            <input type="text" name="b"><br>

            <input type="submit" name="Resoudre" value="Calculer">
        </form>
    
    <?php
    if (isset($_POST["Resoudre"])){
        //récupération des variables
        $a = $_POST["a"];
        $b = $_POST["b"];

        //Les calculs
        if ($a == 0) {
            if($b == 0) {
                echo"Ens. des solutions est R";
            } else{
                echo"Ens. des solutions est vide";
            }
        } else{
            $x = -$b/ $a;
            printf("la solution est : %f", $x);
        }
    }
    ?>
    </center>
    
</body>
</html>