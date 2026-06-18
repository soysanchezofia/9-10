<?php
    require_once "../CONEXION.php";
    require_once "CLASE_USUARIO.php";

    if (isset($_GET['search'])) {
        $search = $_GET['search'];
    
        $obj=new USUARIO();
        $datos=$obj->ConsultarUsuarioPorID($search); 
    } else {
    
        $obj=new USUARIO();
        $datos = $obj->Consultar_usuario(); 
    }

?>
<html lang="en">
<head>
<a href="../pagina_negocio/Negocio_9-10.html" id="a2">
    <img src="Imagenes/Logo_Negocio_9-10.png" alt="Negocio 9-10" width="150" height="100">
</a>
    <link rel="stylesheet" type="text/css" href="css/style.css">
	<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Formulario Usuario</title>
</head>
<body>
    
<form action="PROCESOS/Insertar.php" method="post">

        <div class="container">
           <label>Usuario</label>
           <input required type="Text" name="txtusu" placeholder="ejem@gmail.com" required>
           <p></p>
    </div>

    <div class="container">
        <label>Contraseña</label>
        <input required type="Text" name="txtcontra" placeholder="Contrasena">
        <p></p>
    </div>

    <button>Subir Usuario</button>
    </form>
    <div class="opciones">
            <a href="../INICIO_SESSION/index_logine.php" class="btni">Inicia sesion</a>
        </div>
    <br>

</body>
</html>