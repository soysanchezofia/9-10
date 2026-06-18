<?php 

require_once "../../CONEXION.php";
require_once "../CLASE_DETALLE_FACTURA.php";

$iddetallefact=$_POST['txtid'];
$cantidaddetalle=$_POST['txtcant'];
$idfkfactura=$_POST['txtidfkfa'];
$idfkproducto=$_POST['txtidfkpro'];

    
    $datos=array($iddetallefact,$cantidaddetalle,$idfkfactura,$idfkproducto);

    $obj= new DETALLE_FACTURA();
    if($obj->Insertar_detalle_factura($datos)==1)
    {
        header("location:../index_detalle_factura.php");
    }
    else
    {
        echo "Error al insertar detalle factura";
    }
?>