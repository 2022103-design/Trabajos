<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php
 echo "Bendi con Mentalidad de tiburón, mi Amorcito Pepinillo en Modo guerra" . "<br>";
 $frase1 = "Bendi con Mentalidad de tiburón, mi Amorcito Pepinillo en Modo guerra" ;
 $nivelcringe = 0;
 $nivelrandom = 0;
 $nivelcursi = 0;

 $cringe = [
    "Bendi",
    "Gymrat",
    "Mentalidad de tiburón",
    "Alfa",
    "Sigma",
    "Modo guerra",
    "Inalcanzable",
    "Pick me",
    "UwU",
    "Factos",
    "Flow",
    "Rey",
    "Princeso",
    "Toxiquito",
    "Basado",
];

$random = [
    "Pepinillo",
    "Tostadora",
    "Marciano",
    "Gelatina",
    "Calcetín",
    "Pingüino",
    "Tiburón volador",
    "Croqueta",
    "Lámpara",
    "Dinosaurio",
    "Nube eléctrica",
    "Silla gamer",
    "Helado de brócoli",
    "Robot ninja",
    "Pan galáctico"


];

$cursi = [
    "Amorcito",
    "Corazoncito",
    "Cielito",
    "Osito",
    "Bomboncito",
    "Cariñito",
    "Princesita",
    "Reinita",
    "Estrellita",
    "Mi todo",
    "Mi vida",
    "Ternurita",
    "Mi sol",
    "Mi luna",
    "Mi universo"


];

 foreach ($cringe as $palabra) {
    if (str_contains($frase1, $palabra)) {
        $nivelcringe+=10;
    }
    }

echo "Nivel de cringe " . $nivelcringe. "<br>";


foreach ($random as $palabra) {
    if (str_contains($frase1, $palabra)) {
        $nivelrandom+=15;
    }
    }

echo "Nivel Random " . $nivelrandom. "<br>";
 

foreach ($cursi as $palabra) {
    if (str_contains($frase1, $palabra)) {
        $nivelcursi+=20;
    }
    }

echo "Nivel de cursi " . $nivelcursi; 
 ?>
 
 
 


</body>
</html>