<?php
require_once "../../CONEXION.php";
require_once "../CLASE_CLIENTE.php";


$id=$_POST['txtid'];
$nomcliente=$_POST['txtnom'];
$direccioncliente=$_POST['txtdir'];
$telefono=$_POST['txt_tel'];
$email=$_POST['txt_ema'];
$idempfkcli=$_POST['txtidfkk'];
$estadocliente=$_POST['txtesta'];

$datos = array($id,$nomcliente,$direccioncliente,$telefono,$email,$idempfkcli,$estadocliente);

$obj= new CLIENTE();

if($obj->Actualizar_cliente($datos)==1)
    {
        header("location:../index_cliente.php");
        echo "Se actualizo cliente";
    }
    else
    {       
        echo "Error al actualizar cliente";
    }

?>