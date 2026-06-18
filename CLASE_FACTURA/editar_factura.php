<?php
    require_once "../CONEXION.php";
    $obj=new CONECTAR();
    $conexion=$obj->conexion();
    $id=$_GET['Id_factura'];
    $sql="SELECT Id_factura,Dir_factura,Fecha_factura,Total_factura,Iva_factura,Id_emple_fk_factura,Id_cliente_fk_factura,Id_prod_fk_factura,ESTADO_FACTURA
          from factura
          where Id_factura='$id'";
    $resultado=mysqli_query($conexion,$sql);
    $ver=mysqli_fetch_row($resultado);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scele=1.0">
    <title>FACTURA</title>
            <img src="Imagenes/Logo_Negocio_9-10.png" alt="Negocio 9-10" width="200" height="100">
    <link rel="stylesheet" type="text/css" href="css/style.css">
	<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
    <body>

        <form action="PROCESOS/Actualizar.php" method="POST">

          <div class="title">Actualizar</div>
            
          <div class="container">
            <label>Identificacion</label>
            <input type="text"  name="txtid" value="<?php echo $ver[0] ?>">
            <p></p>
        </div>

        <div class="container">
            <label>Dirreccion</label>
            <input type="text" name="txtdir" value="<?php echo $ver[1] ?>">
            <p></p>
        </div>
        <div class="container">
            <label>Fecha</label>
            <input type="date" name="txtfecha" value="<?php echo $ver[2] ?>">
            <p></p>
        </div>
        <div class="container">
            <label>Subtotal</label>
            <input type="text" name="txtsub" value="<?php echo $ver[3] ?>">
            <p></p>
        </div>
        <div class="container">
            <label>Iva</label>
            <input type="text" name="txtiva" value="<?php echo $ver[4] ?>">
            <p></p>
        </div>
        <div class="container">
            <label>Total</label>
            <input type="text" name="txttotal" value="<?php echo $ver[5] ?>">
            <p></p>
        </div>

       
    <div class="container">
        <label>Identificacion empleado</label>
        <select name="txtidfkemple"  >
                    <option value="1013">1013-Secretaria</option>
                    <option value="2898">2898-Administrador del sistema</option>
                    <option value="11141">11141-Cajero</option>
        </select>
        </div>

    <div class="container">
        <label>Identificacion cliente</label>
        <select name="txtidfkcli"  >
        <option value="101">101-Gonzalo Cuellar	</option>
                    <option value="123">123-Nicoll perea</option>
                    <option value="2234">2234-Juan Quiroga</option>
        </select>
        </div>
        
        <p></p>
    </div>

    <div class="container">
    <label>Identificacion producto</label>
        <select name="txtidfkpro">
                    <option value="1">1-Aguila</option>
                    <option value="20">20-poker</option>
                    <option value="30">30-Club colombia</option>           
                    <option value="40">40-Corona</option>              
                    <option value="50">50-Coronita</option>
                    <option value="60">60-Gaseosa manzana</option>              
                    <option value="70">70-Cocacola</option>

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