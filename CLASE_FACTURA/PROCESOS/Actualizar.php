<?php
require_once "../../CONEXION.php";
require_once "../CLASE_FACTURA.php";


$id=$_POST['txtid'];
$direccion=$_POST['txtdir'];
$fecha=$_POST['txtfecha'];
$sub=$_POST['txtsub'];
$iva=$_POST['txtiva'];
$total=$_POST['txttotal'];
$idfkempleado=$_POST['txtidfkemple'];
$idfkcliente=$_POST['txtidfkcli'];
$idfkproducto=$_POST['txtidfkpro'];
$estado=$_POST['txtesta'];

$datos = array($id,$direccion,$fecha,$sub,$iva,$total,$idfkempleado,$idfkcliente,$idfkproducto,$estado);

$obj= new FACTURA();

if($obj->Actualizar_factura($datos)==1)
    {
        header("location:../index_factura.php");
        echo "Se actualizo factura";
    }
    else
    {       
        echo "Error al actualizar factura";
    }

?>