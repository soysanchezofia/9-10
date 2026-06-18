<?php
    $id=$_GET['Id_entrada'];

    require_once "../../CONEXION.php";
    require_once "../CLASE_ENTRADA_PRODUCTO.php";

    $obj= new ENTRADA_PRODUCTO();
    
    if($obj->Eliminar_entrada_producto($id)==1)
    {
        header("location:../index_entrada_producto.php");
        echo "Registro eliminado entrada producto";
    }
    else
    {
        echo "Error al eliminar los datos del entrada producto";
    }
?>