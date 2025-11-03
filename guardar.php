<?php

include "mysqli_aux.php";

$nombre = $_POST['nombre'];
$categoria = $_POST['categoria'];
$marca = $_POST['marca'];
$precio = $_POST['precio'];

$sql = "INSERT INTO productos (nom_prod, categoria, marca, precio) 
        VALUES ('$nombre', '$categoria', '$marca', $precio)";

$nuevo_id = insertar($sql, "localhost", "tienda_esfuerzo", "root", "root");

if ($nuevo_id) {
    echo "Producto guardado con éxito. El nuevo ID es: $nuevo_id";
    echo '<br><a href="tabla.php">Ver tabla</a>';
    echo '<br><a href="principal.php">Volver al menú</a>';
} else {
    echo "Error, no se pudo guardar el producto.";
}
?>