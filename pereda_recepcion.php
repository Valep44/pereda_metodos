<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = htmlspecialchars(trim($_POST["Nombre"]));
    $ape = htmlspecialchars(trim($_POST["Apellido"]));
    $age = intval($_POST["Edad"]);

    if ($nom === "" || $ape === "" || $age <= 0) {
        echo "<h2>Error: Debe completar todos los campos correctamente.</h2>";
        exit;
    }
    
    $cantNom = strlen($nom);
    $cantApe = strlen($ape);
    $nomMay = strtoupper($nom);
    $edadInvertida = strrev($age);
    $reemplazo= str_replace("a", "@", $nom);
    $contar= count([$nom, $ape, $age]);


    echo "<h2>Informacion del usuario registrado</h2>";

    echo "<p>Nombre ingresado: $nom</p>";
    echo "<p>Apellido ingresado: $ape</p>";
    echo "<p>Edad: $age</p>";

    echo "<hr>";

    echo "<p>El nombre contiene $cantNom caracteres.</p>";
    echo "<p>El apellido contiene $cantApe caracteres.</p>";
    echo "<p>Edad invertida: $edadInvertida</p>";
    echo "<p>Nombre en mayuscula: $nomMay</p>";
    echo "<p>Reeemplazo vocal: $reemplazo</p>";
    echo "<p>Cantidad de elementos: $contar</p>";


    echo "<p><strong>Registro procesado correctamente</strong></p>";

} else {
    echo "Acceso denegado.";
}

?>