<?php
require_once "../../CONEXION.php";
require_once "../CLASE_PROVEEDOR.php";


$idproveedor = $_POST['txtid'];
$empresa=$_POST['txtemp'];
$telefono=$_POST['txt_tel'];
$email=$_POST['txt_ema'];
$idfkemple=$_POST['txtidfk'];
$idfkpro=$_POST['txtidfkk'];
$estado=$_POST['txtesta'];

$datos = array($idproveedor,$empresa,$telefono,$email,$idfkemple,$idfkpro,$estado);

$obj= new PROVEEDOR();

if($obj->Actualizar_proveedor($datos)==1)
    {
        header("location:../index_proveedor.php");
        echo "Se actualizo proveedor";
    }
    else
    {       
        echo "Error al actualizar proveedor";
    }

?>