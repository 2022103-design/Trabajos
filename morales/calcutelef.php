<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php
echo "Calculadora de Edad" . "<br>";
$edad= 30;

$dias = $edad * 365;
$horas = $dias * 24;
$minutos = $horas * 60;
$sema = $dias* 7;
$sem=round($sema,2);

$edadc= 26;
$diasc = $edadc * 365;
$horasc = $diasc * 3;

echo "<br> si desde los 4 años ud tiene telefono ha tenido con un promedio de 3h diarias " . $horasc;

echo"<br> usted tiene ",$edad, " de edad";
echo"<br> usted tiene ",$dias, " días de vida";
echo"<br> usted tiene ",$sem, " semanas de vida";
echo"<br> usted tiene ",$horasc, " horas de vida";
echo"<br> usted tiene ",$minutos, " minutos de vida";
?>
</body>
</html>