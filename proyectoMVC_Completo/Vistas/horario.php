<?php
    $tramos = [
        '08:15:00' => '8:15 - 9:10',
        '09:10:00' => '9:10 - 10:05',
        '10:05:00' => '10:05 - 11:00',
        '11:30:00' => '11:30 - 12:25',
        '12:25:00' => '12:25 - 13:20',
        '13:20:00' => '13:20 - 14:15',
        '14:15:00' => '14:15 - 15:00'
    ];

    $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];
    $cuadricula = [];

    foreach ($dias as $dia) {
        foreach ($tramos as $hora => $etiqueta) {
            $cuadricula[$dia][$hora] = [];
        }
    }

    if (!empty($datos['horario'])) {
        while ($fila = $datos['horario']->fetch_assoc()) {
            $dia = $fila['dia'];
            $hora = $fila['hora'];

            if (isset($cuadricula[$dia][$hora])) {
                $cuadricula[$dia][$hora][] = $fila;
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Horario</title>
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

    <h1>Horario de clase</h1>

    <?php if (!empty($datos['mensaje'])) { ?>
        <p class="mensaje-horario">
            <?= $datos['mensaje'] ?>
        </p>
    <?php } ?>

    <div class="contenedor-horario">
        <table class="tabla-horario">
            <thead>
                <tr>
                    <th>Hora</th>
                    <?php foreach ($dias as $dia) { ?>
                        <th><?= $dia ?></th>
                    <?php } ?>
                </tr>
            </thead>

            <tbody>
                <?php
                    $numero = 1;

                    foreach ($tramos as $hora => $etiqueta) {
                ?>
                    <tr>
                        <th class="columna-hora">
                            <span><?= $numero ?>.ª clase</span>
                            <small><?= $etiqueta ?></small>
                        </th>

                        <?php foreach ($dias as $dia) { ?>
                            <td>
                                <?php if (!empty($cuadricula[$dia][$hora])) { ?>

                                    <?php foreach ($cuadricula[$dia][$hora] as $clase) { ?>
                                        <div class="contenido-clase">
                                            <strong>
                                                <?= $clase['asignatura'] ?? 'Sin asignatura' ?>
                                            </strong>

                                            <span>
                                                <?= $clase['profesor'] ?? 'Sin profesor' ?>
                                            </span>
                                        </div>
                                    <?php } ?>

                                <?php } else { ?>
                                    <span class="sin-clase">—</span>
                                <?php } ?>
                            </td>
                        <?php } ?>
                    </tr>

                    <?php if ($hora === '10:05:00') { ?>
                        <tr class="fila-recreo">
                            <th colspan="6">RECREO · 11:00 - 11:30</th>
                        </tr>
                    <?php } ?>

                <?php
                        $numero++;
                    }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>