<?php 

require_once "../../CONEXION.php";
require_once "../CLASE_FACTURA.php";

    $idfactura = $_POST['txtid'];
    $direccion=$_POST['txtdir'];
    $fecha=$_POST['txtfecha'];
    $sub=$_POST['txtsub'];
    $iva=$_POST['txtiva'];
    $total=$_POST['txttotal'];
    $idfkempleado=$_POST['txtidfkemple'];
    $idfkcliente=$_POST['txtidfkcli'];
    $idfkproducto=$_POST['txtidfkpro'];
    $estado=$_POST['txtesta'];

    
    
    $datos=array($idfactura,$direccion,$fecha,$sub,$iva,$total,$idfkempleado,$idfkcliente,$idfkproducto,$estado);

    $obj= new FACTURA();
    if($obj->Insertar_factura($datos)==1)
    {
        header("location:../index_factura.php");
    }
    else
    {
        echo "Error al insertar factura";
    }
?>