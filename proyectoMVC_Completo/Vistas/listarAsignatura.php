<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de asignaturas</title>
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
    <h1>Listado de asignaturas</h1>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
        </tr>

        <?php
        while ($fila = $datos->fetch_object()) {
            echo "<tr>";
            echo "<td>" . $fila->id_asignatura . "</td>";
            echo "<td>" . $fila->nombre . "</td>";
            echo "</tr>";
        }
        ?>

    </table>

</body>
</html>
