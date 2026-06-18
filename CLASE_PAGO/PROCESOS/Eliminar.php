<?php
    $id=$_GET['Id_pago'];

    require_once "../../CONEXION.PHP";
    require_once "../CLASE_PAGO.PHP";

    $obj= new PAGO();
    
    if($obj->Eliminar_pago($id)==1)
    {
        header("location:../index_pago.php");
        echo "Registro eliminado correctamente";
    }
    else
    {
        echo "Error al eliminar los datos del pago";
    }
?>