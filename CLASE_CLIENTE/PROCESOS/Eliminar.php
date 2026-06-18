<?php
    $id=$_GET['Id_cliente'];

    require_once "../../CONEXION.php";
    require_once "../CLASE_CLIENTE.php";

    $obj= new CLIENTE();
    
    if($obj->Eliminar_cliente($id)==1)
    {
        header("location:../index_cliente.php");
        echo "Registro eliminado correctamente";
    }
    else
    {
        echo "Error al eliminar los datos del cliente";
    }
?>