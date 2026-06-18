<?php
require_once "../../CONEXION.php";
require_once "../CLASE_DETALLE_FACTURA.php";


$id=$_POST['txtid'];
$cantidaddetalle=$_POST['txtcant'];
$idfkfactura=$_POST['txtidfkfa'];
$idfkproducto=$_POST['txtidfkpro'];

$datos = array($id,$cantidaddetalle,$idfkfactura,$idfkproducto);

$obj= new DETALLE_FACTURA();

if($obj->Actualizar_detalle_factura($datos)==1)
    {
        header("location:../index_detalle_factura.php");
        echo "Se actualizo detallle factura";
    }
    else
    {       
        echo "Error al actualizar detalle factura";
    }

?>