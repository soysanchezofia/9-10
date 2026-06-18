<?php 

require_once "../../CONEXION.php";
require_once "../CLASE_VENTA.php";

    $idventa = $_POST['txtid'];
    $precio=$_POST['txtpre'];
    $total=$_POST['txttot'];
    $idfkemple=$_POST['txtidfk'];
    $idfkfactura=$_POST['txtidfkk'];
    $estado=$_POST['txtesta'];
    
    
    $datos=array($idventa,$precio,$total,$idfkemple,$idfkfactura,$estado);

    $obj= new VENTA();
    if($obj->Insertar_venta($datos)==1)
    {
        header("location:../index_venta.php");
    }
    else
    {
        echo "Error al insertar venta";
    }
?>