<?php
    $id=$_GET['id_producto'];

    require_once "../../CONEXION.php";
    require_once "../CLASE_PRODUCTO.php";

    $obj= new PRODUCTO();
    if($obj->Eliminar_producto($id)==1)
    {
        header("location:../index_producto.php");
        echo "Registro eliminado correctamente";
    }
    else
    {
        echo "Error al eliminar los datos del producto";
    }
?>