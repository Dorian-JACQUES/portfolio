<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>equation2</title>
</head>
<body>
<center>
    <h1>Exercice equation 2</h1>
    <form method="post">
        premier coeff : <br>
        <input type="text" name="a"> <br>
        deuxieme coeff : <br>
        <input type="text" name="b"> <br>
        troisieme coeff : <br>
        <input type="text" name="c"> <br>
    <input type="submit" name="resoudre" value="resoudre">
</form>
 
<?php
if (isset($_POST["resoudre"])) {
    $a = $_POST["a"];
    $b = $_POST["b"];
    $c = $_POST["c"];
    if ($a == 0){
        if($b == 0){
            if($c == 0){
                printf("ensemble des solutions R");
            } else {
                printf("ensemble des solutions est vide");
            }
        } else{
            $x= -$c/$b;
            printf("solution:%f",$x);
        }
    } else {
        $d= $b*$b-4*$a*$c;
        if ($d>0){
            $x1 = (-$b-sqrt($d))/2*$a;
            $x2 = (-$b+sqrt($d))/2*$a;
            printf("Premiere solution : %f", $x1);
            printf("Deuxieme solution : %f", $x2);
        } else if($d == 0){
            $x=-$b/2*$a;
            printf("solution x:%f",$x);
        }else{
            printf("pas de solution");
        }
    }
 
}
 
?>
 
</center>
</body>
</html>
 