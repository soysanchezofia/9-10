<?php 

require_once "../../CONEXION.php";
require_once "../CLASE_USUARIO.php";

    $idusuario = $_POST['txtusu'];
    $contraseña=$_POST['txtcontra'];
    
    $datos=array($idusuario,$contraseña);

    $obj= new USUARIO();
    if($obj->Insertar_usuario($datos)==1)
    {
        header("location:../index_usuario.php");
    }
    else
    {
        echo "Error al insertar usuario";
    }
?>