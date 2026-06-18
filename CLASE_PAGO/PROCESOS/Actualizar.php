<?php
require_once "../../CONEXION.php";
require_once "../CLASE_PAGO.php";


$idpago=$_POST['txtid'];
$tipo=$_POST['txttipo'];
$fecha=$_POST['txtfecha'];
$total=$_POST['txttotal'];
$idfkemple=$_POST['txtfk'];

$datos = array($idpago,$tipo,$fecha,$total,$idfkemple);

$obj= new PAGO();

if($obj->Actualizar_pago($datos)==1)
    {
        header("location:../index_pago.php");
        echo "Se actualizo pago";
    }
    else
    {       
        echo "Error al actualizar pago";
    }

?>