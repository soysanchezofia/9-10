<?php
require_once "../CONEXION.php";
$obj=new CONECTAR();
$conexion=$obj->conexion();
$id=$_GET['Id_cliente'];
$sql="SELECT Id_cliente, Nombre_cliente, Direccion_cliente, Telefono_cliente, Email_cliente, Id_empleado_fk_cli, ESTADO_CLIENTE
from CLIENTE
where Id_cliente='$id'";
$resultado=mysqli_query($conexion,$sql);
$ver=mysqli_fetch_row($resultado);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <img src="Imagenes/Logo_Negocio_9-10.png" alt="Negocio 9-10" width="150" height="100">
<link rel="stylesheet" type="text/css" href="css/style_cliente.css">
	<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Actualizar Cliente</title>
</head>
<body>
<form action="PROCESOS/Actualizar.php" method="post">
        <div class="title">CLIENTE</div>
    <input type="text" hidden="" value="<?php  $id ?>" name="Idcliente">
    <p></p>
    <div class="container">
            <label>Identificacion</label>
            <input type="text"  name="txtid" value="<?php echo $ver[0] ?>">
            <p></p>
        </div>
        <div class="container">
            <label>Nombre</label>
            <input type="text" name="txtnom" value="<?php echo $ver[1] ?>">
            <p></p>
        </div>
        <div class="container">
            <label>Direccion</label>
            <input type="text" name="txtdir" value="<?php echo $ver[2] ?>">
            <p></p>
        <div class="container">
            <label>Telefono</label>
            <input type="numeric" name="txt_tel" value="<?php echo $ver[3] ?>">
            <p></p>
        </div>    
        <div class="container">
            <label>Email</label>
            <input type="text" name="txt_ema" value="<?php echo $ver[4] ?>">
            <p></p>
        </div>
        <div class="container">
            <label>Identificacion empleado</label>
            <input type="text" name="txtidfkk" value="<?php echo $ver[5] ?>">
            <p></p>
        </div>
        <div class="container">
            <label>Estado</label>
            <input type="text" name="txtesta" value="<?php echo $ver[6] ?>">
            <p></p>
        </div>
        </div>
        <button>Actualizar datos</button>
    </form>
</body>
</html>