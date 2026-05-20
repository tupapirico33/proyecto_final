<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];

$conexion->query("INSERT INTO profesores(nombre,apellido)
VALUES('$nombre','$apellido')");
?>