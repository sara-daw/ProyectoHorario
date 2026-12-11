<?php

require_once "../Modelos/modeloAsignaturas.php";

class controladorAsignaturas
{
    private $mAsignatura;
    public $vista;

    public function __construct()
    {
        $this->mAsignatura = new modeloAsignaturas();
        $this->vista = "";
    }

    public function login ()
    {
        $datos = $this->mAsignatura->login();
        $datos = $datos->fetch_assoc();
        if($_POST['usuario']== $datos['usuario'] && $_POST['contrasenia']== $datos['contrasenia']){
            session_start();
            $_SESSION['usuario']=$_POST['usuario'];
            $this->vista = ("../Vistas/inicio.html");
        }else{
            echo $datos;
            $this->vista = ("../Vistas/login.html");
        }
    }
    public function listarAsignaturas()
    {
        $asignaturas = $this->mAsignatura->sacarAsignaturas();
        $this->vista = ("../Vistas/listarAsignatura.php");
        return $asignaturas;
    }

    public function listarBorrarAsignaturas()
    {
        $asignaturas = $this->mAsignatura->sacarAsignaturas();
        $this->vista = ("../Vistas/borrarAsignatura.php");
        return $asignaturas;
    }

    public function listarModificarAsignaturas()
    {
        $asignaturas = $this->mAsignatura->sacarAsignaturas();
        $this->vista = ("../Vistas/modificarAsignatura.php");
        return $asignaturas;
    }

    public function insertarAsignatura()
    {
        $nombre = $_POST['nombre'];
        $this->mAsignatura->insertarAsignatura($nombre);
        $asignaturas = $this->mAsignatura->sacarAsignaturas();
        $this->vista = ("../Vistas/guardarAsignatura.html");
        return $asignaturas;
    }

    public function borrarAsignatura()
    {
        $id = $_POST['id'];
        $this->mAsignatura->borrarAsignatura($id);
        $asignaturas = $this->mAsignatura->sacarAsignaturas();
        $this->vista = ("../Vistas/borrarAsignatura.php");
        return $asignaturas;
    }

    public function modificarAsignatura()
    {
        $id = $_POST['id'];
        $nombre = $_POST['nombre'];
        $this->mAsignatura->modificarAsignatura($id, $nombre);
        $asignaturas = $this->mAsignatura->sacarAsignaturas();
        $this->vista = ("../Vistas/modificarAsignatura.php");
        return $asignaturas;
    }

    public function mostrarInicio()
    {
        header("Location: ../Vistas/inicio.html");
    }
    public function mostrarInsertarAsignatura()
    {
        header("Location: ../Vistas/guardarAsignatura.html");
    }
}
