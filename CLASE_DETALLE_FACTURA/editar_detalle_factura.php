<?php
require_once "../CONEXION.php";
$obj=new CONECTAR();
$conexion=$obj->conexion();
$id=$_GET['Id_detalle'];
$sql="SELECT Id_detalle,Cant_detalle,Id_factura_fk_detalle,Id_producto_fk_detalle
from DETALLE_FACTURA
where Id_detalle='$id'";
$resultado=mysqli_query($conexion,$sql);
$ver=mysqli_fetch_row($resultado);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="http://localhost/Negocio9_10PROCEDIMIENTOS/css/style_cliente.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Detalle factura</title>
</head>
<body>
<form action="PROCESOS/Actualizar.php" method="post">
        <div class="title">DETALLE FACTURA</div>
    <input type="text" hidden="" value="<?php  $id ?>" name="Iddetalle">
    <p></p>
    <div class="container">
            <label>Identificacion</label>
            <input type="text"  name="txtid" value="<?php echo $ver[0] ?>">
            <p></p>
        </div>
        <div class="container">
            <label>Cantidad detalle</label>
            <input type="text" name="txtcant" value="<?php echo $ver[1] ?>">
            <p></p>
        </div>
        <div class="container">
            <label>Identificacion factura</label>
            <input type="text" name="txtidfkfa" value="<?php echo $ver[3] ?>">
            <p></p>
        </div>
        <div class="container">
            <label>Identificacion producto</label>
            <input type="text" name="txtidfkpro" value="<?php echo $ver[5] ?>">
            <p></p>
        </div>  
        </div>
        <button>Actualizar datos</button>
    </form>
</body>
</html>