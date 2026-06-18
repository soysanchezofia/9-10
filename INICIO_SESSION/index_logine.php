<!DOCTYPE html>
<html lang="es">
<head>
    <a href="../Centro_de_control/index.html" id="a2">
    <img src="Imagenes/Logo_Negocio_9-10.png" alt="Negocio 9-10" width="150" height="100">
    </a>
<link rel="stylesheet" type="text/css" href="css/style_empleado.css">
	<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <?php
    include('../CONEXION.php');
    include('PROCESOS/validacion.php');
    ?>
    <form action="" method="post" class="form">
        <div class="title">Iniciar Sesion</div>
        <div class="container">
            <label>Correo</label>
            <input required type="text" name="txt_correo" placeholder="ejem@gmail.com">
            <p></p>
        </div>
        <div class="container">
            <label>Contraseña</label>
            <input required type="password" name="txt_password" placeholder="contraseña">
            <p></p>
        </div>
        <input type="submit" name="boton">
    </form>
        
</body>
</html>