<?php 

require_once "../../CONEXION.php";
require_once "../CLASE_CLIENTE.php";

    $idcliente = $_POST['txtid'];
    $nomcliente=$_POST['txtnom'];
    $direccioncliente=$_POST['txtdir'];
    $telefono=$_POST['txt_tel'];
    $email=$_POST['txt_ema'];
    $idempfkcli=$_POST['txtidfkk'];
    $estadocliente=$_POST['txtesta'];


    
    $datos=array($idcliente,$nomcliente,$direccioncliente,$telefono,$email,$idempfkcli,$estadocliente);

    $obj= new CLIENTE();
    if($obj->Insertar_cliente($datos)==1)
    {
        header("location:../index_cliente.php");
    }
    else
    {
        echo "Error al insertar cliente";
    }
?>