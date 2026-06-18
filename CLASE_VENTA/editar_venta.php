<?php
    require_once "../CONEXION.php";
    $obj=new CONECTAR();
    $conexion=$obj->conexion();
    $id=$_GET['Id_venta'];
    $sql="SELECT Id_venta,Precio_venta,Total_venta,Id_empleado_fk_venta,Id_factura_fk_venta,ESTADO_VENTA 
          from Venta
          where Id_venta='$id' ";
    $resultado=mysqli_query($conexion,$sql);
    $ver=mysqli_fetch_row($resultado);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <img src="Imagenes/Logo_Negocio_9-10.png" alt="Negocio 9-10" width="150" height="100">
<link rel="stylesheet" type="text/css" href="css/style_venta.css">
	<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Formulario venta</title>
</head>

        <form action="PROCESOS/Actualizar.php" method="POST">

          <div class="title">Actualizar</div>
            
        <div class="container">
            <label>Identificacion</label>
            <input type="text" name="txtid" value="<?php echo $ver[0] ?>">
            <p></p>
        </div>

        <div class="container">
            <label>Precio</label>
            <input type="text" name="txtpre" value="<?php echo $ver[1] ?>">
            <p></p>
        </div>

        <div class="container">
            <label>Total</label>
            <input type="text" name="txttot" value="<?php echo $ver[2] ?>">
            <p></p>
        </div>
        <div class="container">
        <label>Identificacion empleado</label>
        <select name="txtidfkk"  >
                    <option value="1">1-Secretaria</option>
                    <option value="10134">10134-Vendedor</option>
                    <option value="23897">23897-Gerente</option>
        </select>
        </div>

         <div class="container">
            <label>Identificacion factura</label>
            <select name="txtidfkfa"  >
                    <option value="1">1</option>
                    <option value="1243">1243</option>
                    <option value="2234">2234</option>
        </select>
        </div>
        
        <div class="container">
            <label>Estado</label>
        <select name="txtesta">
            <option value="ACTIVE">Activo</option>
            <option value="INACTIVE">Inactivo</option>
        </select>
            <p></p>
        </div>
            <button> Actualizar</button>
        </form>
        
    </body>

</html>