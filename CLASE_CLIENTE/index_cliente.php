<?php
require_once "../CONEXION.php";
require_once "CLASE_CLIENTE.php";

if (isset($_GET['search'])) {
    $search = $_GET['search'];

    $obj=new CLIENTE();
    $datos=$obj->ConsultarClientePorID($search); 
} else {

    $obj=new CLIENTE();
    $datos = $obj->Consultar_cliente(); 
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
<a href="../Centro_de_control/index.html" id="a2">
    <img src="Imagenes/Logo_Negocio_9-10.png" alt="Negocio 9-10" width="150" height="100">
</a>
<link rel="stylesheet" type="text/css" href="css/style_cliente.css">
	<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Formulario Cliente</title>
</head>

<body>


</form>

    <form action="PROCESOS/Insertar.php" method="post">

        <div class="container">
            <label>Identificacion</label>
            <input type="text" name="txtid" placeholder="Cedula"  pattern="[1234567897634019.,;]+" title="Solo se permiten numeros" required>
            <p></p>
        </div>
        <div class="container">
            <label>Nombre</label>
            <input type="text" name="txtnom" placeholder="Nombre..." pattern="[A-Za-záéíóúÁÉÍÓÚñÑ ]+" title="Solo se permiten letras" required>
            <p></p>
        </div>
        <div class="container">
            <label>Direccion</label>
            <input type="text" name="txtdir" placeholder="Crr,Cl,Cll..." pattern="[Crr Cl Cll 1234567897634019]+" title="Solo se permiten direcciones" required>
            <p></p>
        </div>
        <div class="container">
            <label>Telefono</label>
            <input type="numeric" name="txt_tel" placeholder="312..."  pattern="[1234567897634019.,;]+" title="Solo se permiten numeros" required>
            <p></p>
        </div>
        <div class="container">
            <label>Email</label>
            <input type="text" name="txt_ema" placeholder="Email@gmail.com..." pattern="[A-Za-záéíóúÁÉÍÓÚñÑ @ . com 1234567897634019]+" title="Solo se permiten correos@" required>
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
       
        <button>Subir cliente</button>
        </form>
    <br>

    <section class="section-content">
        <h1>Cliente</h1>
        <div class="search-container">
                    <form method="GET" action="index_cliente.php">
                        <input type="text" name="search" id="search" placeholder="Buscar por id..." class="search-bar">
                        <button type="submit" class="btn3">Buscar</button>
                        <a href="index_cliente.php" class="btn4">Mostrar Todos</a>
                    </form>
                </div>
        <div class="section-txt">
        <div class="table-content">
    <table>
        <tr>
            <thead>
            <td>Identificacion</td>
            <td>Nombre</td>
            <td>Direccion</td>
            <td>Telefono</td>
            <td>Email</td>
            <td>Identificacion empleado</td>
            <td>Estado</td>
            <td>Actualizar</td>
            <td>Eliminar</td>
            </thead>
        </tr>
        <?php
        $obj= new CLIENTE();
        
        foreach($datos as $key)
        {
        ?>
        <tr>
            <tbody>
            <td><?php echo $key['Id_cliente']; ?></td>
            <td><?php echo $key['Nombre_cliente']; ?></td>
            <td><?php echo $key['Direccion_cliente']; ?></td>
            <td><?php echo $key['Telefono_cliente']; ?></td>
            <td><?php echo $key['Email_cliente']; ?></td>
            <td><?php echo $key['Id_empleado_fk_cli']; ?></td>
            <td><?php echo $key['ESTADO_CLIENTE']; ?></td>
            <td>
                <a href="editar_cliente.php?Id_cliente=<?php echo $key['Id_cliente']; ?>"class="actualizar">Actualizar</a>
            </td>
            <td>
                <a href="PROCESOS/Eliminar.php?Id_cliente=<?php echo $key['Id_cliente']; ?>"class="eliminar">Eliminar</a>
            </td>
            </tbody>
        </tr>
        <?php
        }
        ?>
    </table>
    </section>
    </div>
</body>

<a href="../Centro_de_control/index.html">Inicio</a>


</html>