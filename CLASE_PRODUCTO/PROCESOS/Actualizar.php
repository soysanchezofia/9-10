<?php
require_once "../../CONEXION.php";
require_once "../CLASE_PRODUCTO.php";

$id=$_POST['txt_id'];
$precioproducto=$_POST['txt_Pre'];   
$nomproducto=$_POST['txt_nom'];
$cantidadproducto=$_POST['txt_cant'];
$idempleadofkproducto=$_POST['txtidfkk'];
$estado=$_POST['txtesta'];


$datos=array($id,$precioproducto,$nomproducto,$cantidadproducto,$idempleadofkproducto,$estado);

$obj= new PRODUCTO();

if($obj->Actualizar_producto($datos)==1)
    {
        header("location:../index_producto.php");
        echo "Se actualizo producto";
    }
    else
    {       
        echo "Error al actualizar producto";
    }

?>