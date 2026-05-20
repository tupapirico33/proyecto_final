<?php
include("conexion.php");

$res = $conexion->query("SELECT * FROM materias");

while($f = $res->fetch_assoc()){
    echo "<tr>
            <td>".$f['nombre']."</td>
            <td>".$f['id_profesor']."</td>
          </tr>";
}
?>