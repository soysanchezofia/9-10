<?php
    require_once "../CONEXION.php";
    $obj=new CONECTAR();
    $conexion=$obj->conexion();
    $id=$_GET['Id_pago'];
    $sql="SELECT Id_pago, Tipo_pago, Fecha_pago, Total_pago, Id_empleado_fk_pago
          where Id_pago='$id' ";
    $resultado=mysqli_query($conexion,$sql);
    $ver=mysqli_fetch_row($resultado);
?>

<!DOCTYPE html>
<html>
    <head>
        <title></title>
    </head>
    <body>

        <form action="PROCESOS/Actualizar.php" method="POST">

          <div class="title">Actualizar</div>
            
        <div class="container">
            <label> TIPO DE PAGO</label>
            <input type="text" name="txttip" value="<?php echo $ver[0] ?>">
            <p></p>
        </div>
        <div class="container">
            <label>FECHA</label>
            <input type="text" name="txtfecha" value="<?php echo $ver[1] ?>">
            <p></p>
        </div>
        <div class="container">
            <label>TOTAL</label>
            <input type="text" name="txttot" value="<?php echo $ver[3] ?>">
            <p></p>
        </div>
        <div class="container">  
            <label>IDENTIFICADOR EMPLEADO</label>
            <input type="text" name="txtidfk" value="<?php echo $ver[4] ?>">
            <p></p>
        </div>
  
            <button> Actualizar</button>
        </form>
        
    </body>

</html>