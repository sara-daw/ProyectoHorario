<?php
require_once "../Modelos/modeloProfesores.php";

class controladorProfesores
{
    private $modelo;
    public $vista;

    public function __construct()
    {
        $this->modelo = new modeloProfesores();
        $this->vista = "";
    }

    public function listarProfesores()
    {
        $datos = $this->modelo->listar();
        $this->vista = "../Vistas/listarProfesores.php";
        return $datos;
    }

    public function mostrarInsertarProfesor()
    {
        $this->vista = "../Vistas/guardarProfesor.html";
    }

    public function insertarProfesor()
    {
        $this->modelo->insertar(
            trim($_POST['nombre']),
            trim($_POST['email']),
            trim($_POST['tlfn'])
        );
        return $this->listarProfesores();
    }

    public function mostrarModificarProfesores()
    {
        $datos = $this->modelo->listar();
        $this->vista = "../Vistas/modificarProfesores.php";
        return $datos;
    }

    public function modificarProfesor()
    {
        $this->modelo->modificar(
            (int)$_POST['id'],
            trim($_POST['nombre']),
            trim($_POST['email']),
            trim($_POST['tlfn'])
        );
        return $this->listarProfesores();
    }

    public function mostrarBorrarProfesores()
    {
        $datos = $this->modelo->listar();
        $this->vista = "../Vistas/borrarProfesores.php";
        return $datos;
    }

    public function borrarProfesor()
    {
        $this->modelo->borrar((int)$_POST['id']);
        return $this->listarProfesores();
    }
}
