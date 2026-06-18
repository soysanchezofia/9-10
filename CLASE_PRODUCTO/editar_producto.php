<?php
    require_once "../CONEXION.php";
    $obj=new CONECTAR();
    $conexion=$obj->conexion();
    $id=$_GET['Id_producto'];
    $sql="SELECT Id_producto,precio_producto,Nom_producto,cantidad_existente_producto,id_empleado_fk_producto,ESTADO_PRODUCTO
          from PRODUCTO
          where Id_producto='$id'";
    $resultado=mysqli_query($conexion,$sql);
    $ver=mysqli_fetch_row($resultado);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scele=1.0">
    <title>ACTUALIZAR PRODUCTO</title>
    <img src="Imagenes/Logo_Negocio_9-10.png" alt="Negocio 9-10" width="150" height="100">
<link rel="stylesheet" type="text/css" href="css/style.css">
	<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Actualizar Producto</title>
</head>
    <body>

    <form action="PROCESOS/Actualizar.php" method="post">
        <div class="title">ACTUALIZAR PRODUCTO</div>
    <input type="text" hidden="" value="<?php  $id ?>" name="txt_id">
    <p></p>
    <div class="container">
            <label>Identificacion</label>
            <input type="text"  name="txt_id" value="<?php echo $ver[0] ?>">
            <p></p>
        </div>
        <div class="container">
            <label>PRECIO</label>
            <input type="Text" name="txt_Pre" value="<?php echo $ver[1] ?> ">    
            <p></p>
        </div> 
        <div class="container">   
            <label>NOMBRE</label>
            <input type="Text" name="txt_nom" value="<?php echo $ver[2] ?> ">
            <p></p>
        </div>   
        <div class="container">   
            <label>CANTIDAD EXISTENTE</label>
            <input type="Text" name="txt_cant" value="<?php echo $ver[3] ?> ">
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
            <label>Estado</label>
        <select name="txtesta">
            <option value="ACTIVE">Activo</option>
            <option value="INACTIVE">Inactivo</option>
        </select>
            <p></p>
        </div>
        </div>

            <button> Actualizar</button>
        </form>
        
    </body>

</html>