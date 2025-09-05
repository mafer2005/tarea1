<?php
include 'conexion.php';

echo "Bienvenido a la práctica 1 en Xampp";

$sql = "SELECT * FROM productos";  
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {  
    while ($fila = $resultado->fetch_assoc()) {
        echo "ID: " . $fila["id"] . " - Nombre: " . $fila["nombre"] . "<br>";
    }
} else {
    echo "No hay resultados en la tabla.";
}

$conexion->close(); 
?>
