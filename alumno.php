<?php

$conexion = new mysqli("localhost","root","","proyecto_final");

$id = $_GET['id'];

$alumno = $conexion->query("
SELECT * FROM alumnos
WHERE id_alumno = '$id'
")->fetch_assoc();

$notas = $conexion->query("
SELECT * FROM notas
WHERE id_alumno = '$id'
");

?>

<!DOCTYPE html>
<html>

<head>

<title>Panel Alumno</title>

<link rel="stylesheet" href="estilos.css?v=500">

</head>

<body>

<div class="panel-container">

    <!-- HEADER -->

    <div class="topbar">

        <h2>🎓 Panel Alumno</h2>

        <a href="index.php">Cerrar sesión</a>

    </div>

    <!-- BIENVENIDA -->

    <div class="card bienvenida">

        <h1>👋 Hola <?php echo $alumno['nombre']; ?></h1>

        <p>Bienvenido al sistema escolar</p>

    </div>

    <!-- NOTAS -->

    <div class="card">

        <h2>📘 Mis Notas</h2>

        <table>

            <tr>
                <th>ID Nota</th>
                <th>Nota</th>
            </tr>

            <?php

            while($n = $notas->fetch_assoc()){

                echo "
                <tr>
                    <td>{$n['id_nota']}</td>
                    <td>{$n['nota']}</td>
                </tr>
                ";
            }

            ?>

        </table>

    </div>

</div>

</body>
</html>