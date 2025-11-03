<?php
include "mysqli_aux.php";

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$categoria = $_POST['categoria'];
$marca = $_POST['marca'];
$precio = $_POST['precio'];

$sql = "UPDATE productos SET 
            nom_prod = '$nombre', 
            categoria = '$categoria', 
            marca = '$marca', 
            precio = $precio 
        WHERE id_productos = $id";

$exito = ejecutar($sql, "localhost", "tienda_esfuerzo", "root", "root");

if ($exito) {
    echo "Producto con ID $id actualizado con éxito.";
    echo '<br><a href="tabla.php">Ver tabla</a>';
    echo '<br><a href="principal.php">Volver al menú</a>';
} else {
    echo "Error, no se pudo actualizar. Revisa que el ID $id exista.";
}
?>