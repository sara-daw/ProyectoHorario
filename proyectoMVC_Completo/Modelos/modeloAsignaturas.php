<?php

class modeloAsignaturas
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = new mysqli("localhost", "root", "", "horario");

    }

    public function login()
    {
        $consulta = $this->conexion->query("SELECT * FROM asignatura");
        return $consulta;
    }

    public function sacarAsignaturas()
    {
        $consulta = $this->conexion->query("SELECT * FROM asignatura");
        return $consulta;
    }

    public function insertarAsignatura($nombre)
    {
        $consulta = $this->conexion->query(
            "INSERT INTO asignatura (nombre) VALUES ('$nombre')"
        );

        return $consulta;
    }

    public function borrarAsignatura($id)
    {
        $consulta = $this->conexion->query(
            "DELETE FROM asignatura WHERE id_asignatura = '$id'"
        );

        return $consulta;
    }

    public function modificarAsignatura($id, $nombre)
    {
        $consulta = $this->conexion->query(
            "UPDATE asignatura SET nombre = '$nombre' WHERE id_asignatura = '$id'"
        );

        return $consulta;
    }
}
