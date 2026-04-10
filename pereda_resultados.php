<?php

if (isset($_GET["Busqueda"]) && !empty($_GET["Busqueda"])) {

    $datoIngresado = htmlspecialchars(trim($_GET["Busqueda"]));
    $categoria = htmlspecialchars(trim($_GET["Categoria"]));

   
    $cantidadl = strlen($datoIngresado);
    $minus = strtolower($datoIngresado);
    $mayus = strtoupper($categoria);
    $reemplazo = str_replace("i", "1", $datoIngresado);
    $busmayus = strtoupper($datoIngresado);
    $vuelta= strrev($datoIngresado);

   
    echo "<h2>Recoleccion de datos:</h2>";
    echo "<p>Buscaste: $datoIngresado</p>";
    echo "<p>Categoría: $mayus</p>";
    echo "<p>Total de letras de tu busqueda: $cantidadl</p>";
    echo "<p>Tu busqueda en minúsculas: $minus</p>";
    echo "<p>Tu categoria en mayúsculas: $mayus</p>";
    echo "<p>Reemplazo de vocales en tu busqueda: $reemplazo</p>";
    echo "<p>Tu busqueda en mayúsculas: $busmayus</p>";
    echo "<p>Tu busqueda al revés: $vuelta</p>";

} else {
    echo "No ingresaste ningún valor. <a href='pereda_buscar.html'>Regresar</a>";
}

?>