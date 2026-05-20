<?php
include("conexion.php");

$res = $conexion->query("SELECT * FROM profesores");

while($f = $res->fetch_assoc()){
    echo "<tr>
            <td>".$f['nombre']."</td>
            <td>".$f['apellido']."</td>
          </tr>";
}
?>