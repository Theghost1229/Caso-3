<?php
include "mysqli_aux.php";
$id = $_POST['id'];
$sql = "DELETE FROM productos WHERE id_productos = $id";
$exito = ejecutar($sql, "localhost", "tienda_esfuerzo", "root", "root");

if ($exito) {
    echo "Producto con ID $id borrado con éxito.";
    echo '<br><a href="tabla.php">Ver tabla</a>';
    echo '<br><a href="principal.php">Volver al menú</a>';
} else {
    echo "Error, no se pudo borrar. Revisa que el ID $id exista.";
}
?>