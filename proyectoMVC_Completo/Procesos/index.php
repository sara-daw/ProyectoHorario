<?php
    require_once "../config.php";

    if(isset($_GET['controlador']) && isset($_GET['metodo'])) {
        $controlador = $_GET['controlador'];
        $metodo = $_GET['metodo'];
    }else{
        $controlador = CONTROLADOR_DEFECTO;
        $metodo = METODO_DEFECTO;
    }

    require_once "../Controladores/" . $controlador . ".php";
    $objControlador = new $controlador();
    $datos = $objControlador->$metodo();
    require_once $objControlador->vista;
?>
