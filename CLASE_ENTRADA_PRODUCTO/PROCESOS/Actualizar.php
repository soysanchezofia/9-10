<?php
require_once "../../CONEXION.php";
require_once "../CLASE_ENTRADA_PRODUCTO.php";


$id=$_POST['txtid'];
$fechaentraempleado=$_POST['txtfechaentra'];
$cantidad=$_POST['txtcant'];
$valor=$_POST['txtvalor'];
$subtotal=$_POST['txtsub'];
$idfkemp=$_POST['txtidfkk'];
$idfkpro=$_POST['txtidfk'];
$idfkpro=$_POST['txtidfk'];
$estado=$_POST['txtesta'];

$datos = array($id,$fechaentraempleado,$cantidad,$valor,$subtotal,$idfkemp,$idfkpro,$estado);

$obj= new ENTRADA_PRODUCTO();

if($obj->Actualizar_entrada_producto($datos)==1)
    {
        header("location:../index_entrada_producto.php");
        echo "Se actualizo entrada producto";
    }
    else
    {       
        echo "Error al actualizar entrada producto";
    }

?>