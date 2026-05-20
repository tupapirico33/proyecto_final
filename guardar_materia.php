<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$id_profesor = $_POST['id_profesor'];

$conexion->query("INSERT INTO materias(nombre,id_profesor)
VALUES('$nombre','$id_profesor')");
?>