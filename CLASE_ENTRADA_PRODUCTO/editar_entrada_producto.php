<?php
    require_once "../CONEXION.php";
    $obj=new CONECTAR();
    $conexion=$obj->conexion();
    $id=$_GET['Id_entrada'];
    $sql="SELECT Id_entrada, Fecha_entrada, cantidad_entrada, valor_entrada, subtotal, Id_empleado_fk_entra, Id_producto_fk_entra, ESTADO_ENTRADA_PRODUCTO
          from ENTRADA_PRODUCTO
          where Id_entrada='$id' ";
    $resultado=mysqli_query($conexion,$sql);
    $ver=mysqli_fetch_row($resultado);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scele=1.0">
    <title>ACTUALIZAR ENTRADA PRODUCTO</title>
    <img src="Imagenes/Logo_Negocio_9-10.png" alt="Negocio 9-10" width="150" height="100">
<link rel="stylesheet" type="text/css" href="css/style.css">
	<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Actualizar Producto</title>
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
            <label>FECHA DE ENTRADA </label>
            <input type="date" name="txtfechaentra" value="<?php echo $ver[1] ?>">
            <p></p>
        </div>
        <div class="container">
            <label>CANTIDAD ENTRADA</label>
            <input type="text" name="txtcant" value="<?php echo $ver[2] ?>">
            <p></p>
        </div>
        <div class="container">  
            <label>VALOR</label>
            <input type="text" name="txtvalor" value="<?php echo $ver[3] ?>">
            <p></p>
        </div>
        <div class="container">  
            <label>SUBTOTAL</label>
            <input type="text" name="txtsub" value="<?php echo $ver[4] ?>">
            <p></p>
        </div>
        <div class="container">
        <label>Identificacion empleado</label>
        <select name="txtidfkk"  >
                    <option value="1013">1013-Secretaria</option>
                    <option value="2898">2898-Administrador del sistema</option>
                    <option value="11141">11141-Cajero</option>
        </select>
    </div>

    <div class="container">
    <label>Identificacion producto</label>
        <select name="txtidfk"  >
                    <option value="10">10-Aguila</option>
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
            <p></p>
    </div>
            <button>Actualizar</button>
        </form>
        
    </body>

</html>