<?php
require_once "../Modelos/modeloHorario.php";

class controladorHorario
{
    private $modelo;
    public $vista;

    public function __construct()
    {
        $this->modelo = new modeloHorario();
        $this->vista = "";
    }

    public function mostrarFormulario()
    {
        $datos = [
            "asignaturas" => $this->modelo->listarAsignaturas(),
            "profesores" => $this->modelo->listarProfesores()
        ];
        $this->vista = "../Vistas/guardarHorario.php";
        return $datos;
    }

    public function guardarHorario()
    {
        $correcto = $this->modelo->insertarEnHorario(
            $_POST['dia'],
            $_POST['hora'],
            (int)$_POST['id_asignatura'],
            (int)$_POST['id_profesor']
        );

        $this->vista = "../Vistas/horario.php";
        return [
            "horario" => $this->modelo->obtenerHorario(),
            "mensaje" => $correcto
                ? "La clase se ha añadido al horario."
                : "No se ha podido guardar. Comprueba los datos y las relaciones de la base de datos."
        ];
    }

    public function verHorario()
    {
        $this->vista = "../Vistas/horario.php";
        return [
            "horario" => $this->modelo->obtenerHorario(),
            "mensaje" => ""
        ];
    }
}
