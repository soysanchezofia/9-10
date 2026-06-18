<?php
    $id=$_GET['Id_factura'];

    require_once "../../CONEXION.php";
    require_once "../CLASE_FACTURA.php";

    $obj= new FACTURA();
    
    if($obj->Eliminar_factura($id)==1)
    {
        header("location:../index_factura.php");
        echo "Registro eliminado correctamente";
    }
    else
    {
        echo "Error al eliminar los datos del factura";
    }
?>