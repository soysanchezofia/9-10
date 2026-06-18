<?php
 $id=$_GET['Id_empleado'];

 require_once "../../CONEXION.php";
 require_once "../CLASE_EMPLEADO.php";

    $obj= new EMPLEADO();
    if($obj->Eliminar_empleado($id)==1)
    {
        header("location:../index_empleado.php");
        echo "Registro eliminado correctamente";
    }
    else
    {
        echo "Error al eliminar los datos del empleado";
    }
?>