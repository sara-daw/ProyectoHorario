<?php
class modeloProfesores
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = new mysqli("localhost", "root", "", "horario");
        $this->conexion->set_charset("utf8mb4");
    }

    public function listar()
    {
        return $this->conexion->query("SELECT * FROM profesores ORDER BY nombre");
    }

    public function insertar($nombre, $email, $tlfn)
    {
        $stmt = $this->conexion->prepare(
            "INSERT INTO profesores (nombre, email, tlfn) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $nombre, $email, $tlfn);
        return $stmt->execute();
    }

    public function modificar($id, $nombre, $email, $tlfn)
    {
        $stmt = $this->conexion->prepare(
            "UPDATE profesores SET nombre = ?, email = ?, tlfn = ? WHERE id_profesor = ?"
        );
        $stmt->bind_param("sssi", $nombre, $email, $tlfn, $id);
        return $stmt->execute();
    }

    public function borrar($id)
    {
        $stmt = $this->conexion->prepare(
            "DELETE FROM profesores WHERE id_profesor = ?"
        );
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
