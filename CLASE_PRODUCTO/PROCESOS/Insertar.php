<?php 

require_once "../../CONEXION.php";
require_once "../CLASE_PRODUCTO.php";

    $idproducto = $_POST['txt_id'];
    $precioproducto=$_POST['txt_Pre'];
    $nomproducto=$_POST['txt_nom'];
    $cantidadproducto=$_POST['txt_cant'];
    $idempleadofkproducto=$_POST['txtidfkk'];
    $estado=$_POST['txtesta'];

    
    $datos=array($idproducto,$precioproducto,$nomproducto,$cantidadproducto,$idempleadofkproducto,$estado);

    $obj= new PRODUCTO();
    if($obj->Insertar_producto($datos)==1)
    {
        header("location:../index_producto.php");
    }
    else
    {
        echo "Error al insertar producto";
    }
?>