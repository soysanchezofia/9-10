<?php
    require_once "../CONEXION.php";
    $obj=new CONECTAR();
    $conexion=$obj->conexion();
    $id=$_GET['Usuario'];
    $sql="SELECT Usuario,contraseña_usu
          from USUARIO
          where Usuario='$id'";
    $resultado=mysqli_query($conexion,$sql);
    $ver=mysqli_fetch_row($resultado);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scele=1.0">
    <title>ACTUALIZAR USUARIO</title>
            <img src="Imagenes/Logo_Negocio_9-10.png" alt="Negocio 9-10" width="200" height="100">
    <link rel="stylesheet" type="text/css" href="css/style_usuario.css">
	<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
        <form action="PROCESOS/Actualizar.php" method="POST">

          <div class="title">Actualizar</div>
  
        <div class="container">
            <label>Contraseña</label>
            <input type="text" name="txtcontra" value="<?php echo $ver[1] ?>">
            <p></p>
        </div>
        </div>
    
            <button> Actualizar</button>
        </form>
        
    </body>

</html>