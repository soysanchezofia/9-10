<?php
    $id=$_GET['Id_venta'];

    require_once "../../CONEXION.php";
    require_once "../CLASE_VENTA.php";

    $obj= new VENTA();
    
    if($obj->Eliminar_venta($id)==1)
    {
        header("location:../index_venta.php");
        echo "Registro eliminado correctamente";
    }
    else
    {
        echo "Error al eliminar los datos del venta";
    }
?>