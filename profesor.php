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

                echo "<option value='{$p['id_profesor']}'>
                {$p['nombre']} {$p['apellido']}
                </option>";
            }

            ?>

        </select>

        <button type="submit">
            Entrar Profesor
        </button>

    </form>

</div>