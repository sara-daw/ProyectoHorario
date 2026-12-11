<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Añadir clase al horario</title>
    <link rel="stylesheet" href="../Vistas/CSS/asignaturas.css">
    <link rel="stylesheet" href="../Vistas/CSS/horario.css">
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
    <h1>Añadir clase al horario</h1>
    <form method="POST" action="../Procesos/index.php?controlador=controladorHorario&metodo=guardarHorario">
        <label for="dia">Día:</label>

        <select name="dia" id="dia" required>

            <option value="Lunes">Lunes</option><option value="Martes">Martes</option><option value="Miércoles">Miércoles</option><option value="Jueves">Jueves</option><option value="Viernes">Viernes</option>
        </select>
        <label for="hora">Clase:</label>
        <select name="hora" id="hora" required>
            <option value="08:15:00">1.ª clase · 8:15 - 9:10</option>
            <option value="09:10:00">2.ª clase · 9:10 - 10:05</option>
            <option value="10:05:00">3.ª clase · 10:05 - 11:00</option>
            <option value="11:30:00">4.ª clase · 11:30 - 12:25</option>
            <option value="12:25:00">5.ª clase · 12:25 - 13:20</option>
            <option value="13:20:00">6.ª clase · 13:20 - 14:15</option>
            <option value="14:15:00">7.ª clase · 14:15 - 15:00</option>
        </select>
        <label for="id_asignatura">Asignatura:</label>
        <select name="id_asignatura" id="id_asignatura" required>
            <?php while ($fila = $datos['asignaturas']->fetch_assoc()) { ?>
                <option value="<?= (int)$fila['id_asignatura'] ?>"><?= htmlspecialchars($fila['nombre']) ?></option>
            <?php } ?>
        </select>
        <label for="id_profesor">Profesor:</label>
        <select name="id_profesor" id="id_profesor" required>
            <?php while ($fila = $datos['profesores']->fetch_assoc()) { ?>
                <option value="<?= (int)$fila['id_profesor'] ?>"><?= htmlspecialchars($fila['nombre']) ?></option>
            <?php } ?>
        </select>
        <input type="submit" value="Guardar horario">
    </form>
</body>
</html>
