<?php
    $id=$_GET['Usuario'];

    require_once "../../CONEXION.php";
    require_once "../CLASE_USUARIO.php";

    $obj= new USUARIO();
    
    if($obj->Eliminar_usuario($id)==1)
    {
        header("location:../index_usuario.php");
        echo "Registro eliminado correctamente";
    }
    else
    {
        echo "Error al eliminar los datos del usuario";
    }
?>