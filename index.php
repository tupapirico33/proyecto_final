<?php

$conexion = new mysqli("localhost","root","","proyecto_final");

/* ===== REGISTRAR ALUMNO ===== */

if(isset($_POST['registrar_alumno'])){

    $nombre = $_POST['nombre'];

    $apellido = $_POST['apellido'];

    $conexion->query("
    INSERT INTO alumnos(nombre, apellido)
    VALUES('$nombre','$apellido')
    ");

    header("Location:index.php");
    exit();
}

/* ===== REGISTRAR PROFESOR ===== */

if(isset($_POST['registrar_profesor'])){

    $nombre = $_POST['nombre_prof'];

    $apellido = $_POST['apellido_prof'];

    $conexion->query("
    INSERT INTO profesores(nombre, apellido)
    VALUES('$nombre','$apellido')
    ");

    header("Location:index.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Sistema Escolar</title>

<link rel="stylesheet" href="estilos.css?v=999">

</head>

<body>

<div class="login-box">

    <!-- TITULO -->

    <div class="header">

        <h1>📚 Sistema Escolar</h1>

        <p>Ingresá al sistema</p>

    </div>

    <!-- LOGIN -->

    <div class="selector-login">

        <!-- ALUMNO -->

        <div class="login-directo">

            <h3>👨‍🎓 Alumno</h3>

            <form action="alumno.php" method="GET">

                <input
                type="text"
                id="buscarAlumno"
                placeholder="🔍 Buscar alumno..."
                onkeyup="filtrarAlumnos()">

                <select name="id" required>

                    <option value="">
                        Seleccionar alumno
                    </option>

                    <?php

                    $res = $conexion->query("SELECT * FROM alumnos");

                    while($a = $res->fetch_assoc()){

                        echo "
                        <option value='{$a['id_alumno']}'>
                        {$a['nombre']} {$a['apellido']}
                        </option>
                        ";
                    }

                    ?>

                </select>

                <button type="submit">
                    Entrar Alumno
                </button>

            </form>

        </div>

        <!-- PROFESOR -->

        <div class="login-directo">

            <h3>👨‍🏫 Profesor</h3>

            <form action="profesor.php" method="GET">

                <input
                type="text"
                id="buscarProfesor"
                placeholder="🔍 Buscar profesor..."
                onkeyup="filtrarProfesores()">

                <select name="id" required>

                    <option value="">
                        Seleccionar profesor
                    </option>

                    <?php

                    $res = $conexion->query("SELECT * FROM profesores");

                    while($p = $res->fetch_assoc()){

                        echo "
                        <option value='{$p['id_profesor']}'>
                        {$p['nombre']} {$p['apellido']}
                        </option>
                        ";
                    }

                    ?>

                </select>

                <button type="submit">
                    Entrar Profesor
                </button>

            </form>

        </div>

    </div>

    <!-- LINEA -->

    <div class="divider"></div>

    <!-- REGISTROS -->

    <div class="register">

        <!-- NUEVO ALUMNO -->

        <div class="login-directo">

            <h3>➕ Nuevo Alumno</h3>

            <form method="POST">

                <input
                type="text"
                name="nombre"
                placeholder="Nombre"
                required>

                <input
                type="text"
                name="apellido"
                placeholder="Apellido"
                required>

                <button name="registrar_alumno">
                    Registrar Alumno
                </button>

            </form>

        </div>

        <!-- NUEVO PROFESOR -->

        <div class="login-directo">

            <h3>➕ Nuevo Profesor</h3>

            <form method="POST">

                <input
                type="text"
                name="nombre_prof"
                placeholder="Nombre"
                required>

                <input
                type="text"
                name="apellido_prof"
                placeholder="Apellido"
                required>

                <button name="registrar_profesor">
                    Registrar Profesor
                </button>

            </form>

        </div>

    </div>

</div>

<script src="script.js?v=999"></script>

</body>
</html>