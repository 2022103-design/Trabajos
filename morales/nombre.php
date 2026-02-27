<!DOCTYPE html>
<html>
<body>

<h1>Papi Waldo en la mezcla</h1>
<?php

$nombre = "Calderón";
$nombre2 = "Marrybeth";
$alias = "";
$porcentaje = 0;

$porcentaje = strlen($nombre) * strlen($nombre2);
if (str_contains($nombre, "a") && str_contains($nombre2, "a")) {
    $porcentaje += 15;

}
$porcentaje += rand(0, 30);
echo "El porcentaje de compatibilidad entre $nombre y $nombre2 es: $porcentaje%";

$alias = substr($nombre, 0, 3) . substr($nombre2, 0, 3);
echo "<br> El alias de $nombre y $nombre2 es: $alias";
?>

</body>
</html>