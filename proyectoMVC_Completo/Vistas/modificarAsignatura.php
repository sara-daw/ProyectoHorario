<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar asignaturas</title>
    <link rel="stylesheet" href="../Vistas/CSS/asignaturas.css">
</head>
<body>
    <nav>
    <ul>
        <li><a href="../Vistas/inicio.html">Inicio</a></li>

        <li><a href="../Procesos/index.php?controlador=controladorAsignaturas&metodo=listarAsignaturas">Asignaturas</a></li>
        <li><a href="../Procesos/index.php?controlador=controladorAsignaturas&metodo=mostrarInsertarAsignatura">Añadir asignatura</a></li>
        <li><a href="../Procesos/index.php?controlador=controladorAsignaturas&metodo=listarModificarAsignaturas">Modificar asignatura</a></li>
        <li><a href="../Procesos/index.php?controlador=controladorAsignaturas&metodo=listarBorrarAsignaturas">Borrar asignatura</a></li>

        <li><a href="../Procesos/index.php?controlador=controladorProfesores&metodo=listarProfesores">Profesores</a></li>
        <li><a href="../Procesos/index.php?controlador=controladorProfesores&metodo=mostrarInsertarProfesor">Añadir profesor</a></li>
        <li><a href="../Procesos/index.php?controlador=controladorProfesores&metodo=mostrarModificarProfesores">Modificar profesor</a></li>
        <li><a href="../Procesos/index.php?controlador=controladorProfesores&metodo=mostrarBorrarProfesores">Borrar profesor</a></li>

        <li><a href="../Procesos/index.php?controlador=controladorHorario&metodo=verHorario">Horario</a></li>
        <li><a href="../Procesos/index.php?controlador=controladorHorario&metodo=mostrarFormulario">Añadir clase al horario</a></li>
    </ul>
</nav>
    <h1>Modificar asignatura</h1>

    <form method="POST" action="../Procesos/index.php?controlador=controladorAsignaturas&metodo=modificarAsignatura">

        <label for="id">Asignatura:</label>

        <select name="id" id="id">

            <?php
            while ($fila = $datos->fetch_assoc()) {
                echo "<option value='" . $fila['id_asignatura'] . "'>";
                echo $fila['nombre'];
                echo "</option>";
            }
            ?>

        </select>

        <br><br>

        <label for="nombre">Nuevo nombre:</label>
        <input type="text" id="nombre" name="nombre" required>

        <br><br>

        <input type="submit" name="enviar" value="Modificar">

    </form>

</body>
</html>
