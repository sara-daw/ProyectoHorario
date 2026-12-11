<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar profesor</title>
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

    <h1>Modificar profesor</h1>

    <form method="POST" action="../Procesos/index.php?controlador=controladorProfesores&metodo=modificarProfesor">
        <label for="id">Profesor:</label>

        <select name="id" id="id" required>
            <?php while ($fila = $datos->fetch_assoc()) { ?>
                <option value="<?= (int)$fila['id_profesor'] ?>">
                    <?= $fila['nombre'] ?>
                </option>
            <?php } ?>
        </select>

        <label for="nombre">Nuevo nombre:</label>
        <input type="text" name="nombre" id="nombre" required>

        <label for="email">Nuevo correo:</label>
        <input type="email" name="email" id="email" required>

        <label for="tlfn">Nuevo teléfono:</label>
        <input type="text" name="tlfn" id="tlfn" required>

        <input type="submit" value="Modificar">
    </form>

</body>
</html>