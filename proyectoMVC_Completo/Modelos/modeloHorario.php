<?php
class modeloHorario
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = new mysqli("localhost", "root", "", "horario");
        $this->conexion->set_charset("utf8mb4");
    }

    public function listarAsignaturas()
    {
        return $this->conexion->query(
            "SELECT id_asignatura, nombre FROM asignatura ORDER BY nombre"
        );
    }

    public function listarProfesores()
    {
        return $this->conexion->query(
            "SELECT id_profesor, nombre FROM profesores ORDER BY nombre"
        );
    }

    public function insertarEnHorario($dia, $hora, $idAsignatura, $idProfesor)
    {
        $this->conexion->begin_transaction();

        try {
            $stmt = $this->conexion->prepare(
                "SELECT id_horario FROM horario WHERE dia = ? AND hora = ?"
            );
            $stmt->bind_param("ss", $dia, $hora);
            $stmt->execute();
            $fila = $stmt->get_result()->fetch_assoc();

            if ($fila) {
                $idHorario = (int)$fila['id_horario'];
            } else {
                $stmt = $this->conexion->prepare(
                    "INSERT INTO horario (dia, hora) VALUES (?, ?)"
                );
                $stmt->bind_param("ss", $dia, $hora);
                $stmt->execute();
                $idHorario = $this->conexion->insert_id;
            }

            // Cada día y tramo solo puede tener una clase.
            $stmt = $this->conexion->prepare(
                "SELECT COUNT(*) AS total FROM horario_asignatura_profesor WHERE id_horario = ?"
            );
            $stmt->bind_param("i", $idHorario);
            $stmt->execute();
            $ocupada = (int)$stmt->get_result()->fetch_assoc()['total'];
            if ($ocupada > 0) {
                $this->conexion->rollback();
                return false;
            }

            $stmt = $this->conexion->prepare(
                "INSERT INTO horario_asignatura_profesor
                 (id_horario, id_asignatura, id_profesor) VALUES (?, ?, ?)"
            );
            $stmt->bind_param("iii", $idHorario, $idAsignatura, $idProfesor);
            $stmt->execute();

            $this->conexion->commit();
            return true;
        } catch (Throwable $e) {
            $this->conexion->rollback();
            return false;
        }
    }

    public function obtenerHorario()
    {
        return $this->conexion->query(
            "SELECT h.id_horario, h.dia, h.hora,
                    a.nombre AS asignatura, p.nombre AS profesor
             FROM horario h
             LEFT JOIN horario_asignatura_profesor hap
                    ON h.id_horario = hap.id_horario
             LEFT JOIN asignatura a ON hap.id_asignatura = a.id_asignatura
             LEFT JOIN profesores p ON hap.id_profesor = p.id_profesor
             ORDER BY FIELD(h.dia, 'Lunes','Martes','Miércoles','Jueves','Viernes'),
                      h.hora"
        );
    }
}
