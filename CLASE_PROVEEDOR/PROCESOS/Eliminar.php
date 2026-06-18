<?php
    $id=$_GET['Id_proveedor'];

    require_once "../../CONEXION.php";
    require_once "../CLASE_PROVEEDOR.php";

    $obj= new PROVEEDOR();
    
    if($obj->Eliminar_proveedor($id)==1)
    {
        header("location:../index_proveedor.php");
        echo "Registro eliminado correctamente";
    }
    else
    {
        echo "Error al eliminar los datos del proveedor";
    }
?>