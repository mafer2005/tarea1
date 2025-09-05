<?php
$servidor="localhost";
$usuario="usuario_tienda";
$password="segura123";
$base_datos="tienda";

$conexion=new mysqli($servidor,$usuario,$password,$base_datos);
if($conexion->connect_error){
    die("Error en la conexion: " . $conexion->connect_error);
}else{
    echo"Conexion exitosa ";
}

?>