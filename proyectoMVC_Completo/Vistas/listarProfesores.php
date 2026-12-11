<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de profesores</title>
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

    <h1>Listado de profesores</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Teléfono</th>
        </tr>

        <?php while ($fila = $datos->fetch_assoc()) { ?>
            <tr>
                <td><?= $fila['id_profesor'] ?></td>
                <td><?= $fila['nombre'] ?></td>
                <td><?= $fila['email'] ?></td>
                <td><?= $fila['tlfn'] ?></td>
            </tr>
        <?php } ?>
    </table>

</body>
</html>