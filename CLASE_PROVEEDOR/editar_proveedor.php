<?php
    require_once "../CONEXION.php";
    $obj=new CONECTAR();
    $conexion=$obj->conexion();
    $id=$_GET['Id_proveedor'];
    $sql="SELECT Id_proveedor, Empresa_proveedor, Telefono_proveedor, Email_proveedor, id_empleado_fk_proveedor, id_producto_fk_proveedor, ESTADO_PROVEEDOR
          from PROVEEDOR
          where Id_proveedor='$id' ";
    $resultado=mysqli_query($conexion,$sql);
    $ver=mysqli_fetch_row($resultado);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scele=1.0">
    <title>ACTUALIZAR PROVEEDOR</title>
            <img src="Imagenes/Logo_Negocio_9-10.png" alt="Negocio 9-10" width="200" height="100">
    <link rel="stylesheet" type="text/css" href="css/style_proveedor.css">
	<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
    <body>

        <form action="PROCESOS/Actualizar.php" method="POST">

          <div class="title">Actualizar</div>
            
        <div class="container">
            <label>Identificador</label>
            <input type="text" name="txtid" value="<?php echo $ver[0] ?>">
            <p></p>
        </div>
        <div class="container">
            <label>Empresa</label>
            <input type="text" name="txtemp" value="<?php echo $ver[1] ?>">
            <p></p>
        </div>
        <div class="container">
            <label>Telefono</label>
            <input type="numeric" name="txt_tel" value="<?php echo $ver[2] ?>">
            <p></p>
        </div>    
        <div class="container">
            <label>Email</label>
            <input type="text" name="txt_ema" value="<?php echo $ver[3] ?>">
            <p></p>
        </div>
        <div class="container">
    <label>Identificacion empleado</label>
        <select name="txtidfk"  >
                    <option value="1">1-Secretaria</option>
                    <option value="10134">10134-Vendedor</option>
                    <option value="23897">23897-Gerente</option>
        </select>
    </div>
    <div class="container">
    <label>Identificacion producto</label>
        <select name="txtidfkk"  >
                    <option value="1">1-Aguila</option>
                    <option value="20">20-poker</option>
                    <option value="30">30-Club colombia</option>           
                    <option value="40">40-Corona</option>              
                    <option value="50">50-Coronita</option>
                    <option value="60">40-Gaseosa manzana</option>              
                    <option value="70">50-Cocacola</option>

        </select>
    </div>

    <div class="container">
    <label>Estado</label>
            <select name="txtesta">
            <option value="ACTIVE">Activo</option>
            <option value="INACTIVE">Inactivo</option>
        </select>
     </div>
            <p></p>
        </div>
            <button> Actualizar</button>
        </form>
        
    </body>

</html>