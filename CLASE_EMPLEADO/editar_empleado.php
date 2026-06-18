<?php
require_once "../CONEXION.php";
$obj=new CONECTAR();
$conexion=$obj->conexion();
$id=$_GET['Id_empleado'];
$sql="SELECT Id_empleado,Nom_emple,Telefono_empleado,Email_empleado,Fecha_naci_empleado,Fecha_entra_empleado,Rh_empleado,Cargo_empleado,Direccion_empleado,Salario_empleado,ESTADO_EMPLEADO
from EMPLEADO
where Id_empleado='$id'";
$resultado=mysqli_query($conexion,$sql);
$ver=mysqli_fetch_row($resultado);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <img src="Imagenes/Logo_Negocio_9-10.png" alt="Negocio 9-10" width="150" height="100">
<link rel="stylesheet" type="text/css" href="css/style_empleado.css">
	<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Actualizar</title>
</head>
<body>
    <form action="PROCESOS/Actualizarempleado.php" method="post">
        <div class="title">ACTUALIZAR EMPLEADO</div>
    <input type="text" hidden="" value="<?php  $id ?>" name="txt_id">
    <p></p>

       <div class="container">
            <label>Identificacion</label>
            <input type="text"  name="txt_id" value="<?php echo $ver[0] ?>">
            <p></p>
        </div>

        <div class="container">
            <label>Nombre</label>
            <input type="text" name="txt_nom" value="<?php echo $ver[1] ?>">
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
            <label>Fecha nacimiento</label>
            <input type="date" name="txt_fech" value="<?php echo $ver[4] ?>">
            <p></p>
        </div>
        <div class="container">
            <label>Fecha de entrada</label>
            <input type="date" name="txt_fech" value="<?php echo $ver[5] ?>">
            <p></p>
        </div>
        <div class="container">
            <label>Rh</label>
            <input type="text" name="txt_rh" value="<?php echo $ver[6] ?>">
            <p></p>
            <div class="container">
            <label>Cargo</label>
            <input type="text" name="txt_car" value="<?php echo $ver[7] ?>">
            <p></p>
        </div>
        <div class="container">
            <label>Direccion</label>
            <input type="text" name="txt_dir" value="<?php echo $ver[8] ?>">
            <p></p>
        </div>
        <div class="container">
            <label>Salario</label>
            <input type="text" name="txt_sal" value="<?php echo $ver[9] ?>">
            <p></p>
        </div>
        <div class="container">
            <label>Estado</label>
            <select name="txt_esta">
            <option value="ACTIVE">Activo</option>
            <option value="INACTIVE">Inactivo</option>
        </select>
        <p></p>
        </div>
        </div>
        <button>Actualizar datos</button>
    </form>
</body>
</html>