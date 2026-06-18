<?php
require_once "../../CONEXION.php";
require_once "../CLASE_USUARIO.php";


$id=$_POST['txtusu'];
$contraseña=$_POST['txtcontra'];

$datos = array($id,$contraseña);

$obj= new USUARIO();

if($obj->Actualizar_usuario($datos)==1)
    {
        header("location:../index_usuario.php");
        echo "Se actualizo usuario";
    }
    else
    {       
        echo "Error al actualizar usuario";
    }

?>