<?php 

require_once "../../CONEXION.php";
require_once "../CLASE_ENTRADA_PRODUCTO.php";

    $identrada = $_POST['txtid'];
    $fechaentraempleado=$_POST['txtfechaentra'];
    $cantidad=$_POST['txtcant'];
    $valor=$_POST['txtvalor'];
    $subtotal=$_POST['txtsub'];
    $idfkemp=$_POST['txtidfk'];
    $idfkpro=$_POST['txtidfkk'];
    $estado=$_POST['txtesta'];
    
    
    $datos=array($identrada,$fechaentraempleado,$cantidad,$valor,$subtotal,$idfkemp,$idfkpro,$estado);

    $obj= new ENTRADA_PRODUCTO();
    if($obj->Insertar_entrada_producto($datos)==1)
    {
        header("location:../index_entrada_producto.php");
    }
    else
    {
        echo "Error al insertar entrada producto";
    }
?>