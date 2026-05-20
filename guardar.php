<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$curso = $_POST['curso'];

$sql = "INSERT INTO alumnos(nombre,apellido,curso)
VALUES('$nombre','$apellido','$curso')";

$conexion->query($sql);

echo "OK";
?>