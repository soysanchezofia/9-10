<?php 

require_once "../../CONEXION.php";
require_once "../CLASE_EMPLEADO.php";

    $idempleado = $_POST['txt_id'];
    $nomemple=$_POST['txt_nom'];
    $telefonoemple=$_POST['txt_tel'];
    $emailemple=$_POST['txt_ema'];
    $fechanaciempleado=$_POST['txt_fech'];
    $fechaentraempleado=$_POST['txt_fech'];
    $rhempleado=$_POST['txt_rh'];
    $cargoempleado=$_POST['txt_cargo'];
    $dirempleado=$_POST['txt_dir'];
    $salempleado=$_POST['txt_sal'];
    $estadoempleado=$_POST['txt_esta'];
    
    
    $datos=array($idempleado,$nomemple,$telefonoemple,$emailemple,$fechanaciempleado,$fechaentraempleado,$rhempleado,$cargoempleado,$dirempleado,$salempleado,$estadoempleado);

    $obj= new EMPLEADO();
    if($obj->Insertar_empleado($datos)==1)
    {
        header("location:../index_empleado.php");
    }
    else
    {
        echo "Error al insertar empleado";
    }
?>