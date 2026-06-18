<?php
require_once "../CONEXION.php";
require_once "CLASE_EMPLEADO.php";

if (isset($_GET['search'])) {
    $search = $_GET['search'];

    $obj=new EMPLEADO();
    $datos=$obj->ConsultarEmpleadoPorID($search); 
} else {

    $obj=new EMPLEADO();
    $datos = $obj->Consultar_empleado(); 
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <a href="../Centro_de_control/index.html" id="a2">
    <img src="Imagenes/Logo_Negocio_9-10.png" alt="Negocio 9-10" width="150" height="100">
    </a>
    <link rel="stylesheet" type="text/css" href="css/style_empleado.css">
	<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Formulario Empleado</title>
</head>
<body>




    <form action="PROCESOS/Insertarempleado.php" method="post">

        <div class="container">
            <label>Identificacion</label>
            <input type="text" name="txt_id" placeholder="Cedula" required>
            <p></p>
        </div>
        <div class="container">
            <label>Nombre</label>
            <input type="text" name="txt_nom" placeholder="Nombre..." pattern="[A-Za-záéíóúÁÉÍÓÚñÑ ]+" title="Solo se permiten letras" required>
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
            <label>Fecha nacimiento</label>
            <input type="date" name="txt_fech" placeholder="Fecha" required>
            <p></p>
        </div>
        <div class="container">
            <label>Fecha de entrada</label>
            <input type="date" name="txt_fech" placeholder="Fecha" required>
            <p></p>
        </div>
        <div class="container">
            <label>Rh</label>
            <input type="text" name="txt_rh" placeholder="A+ A- B+ B-AB+ AB- O+ O-..." pattern="[A+ A- B+ B-AB+ AB- O+ O-] +" title="Solo se permiten rh" required>
            <p></p>
        </div>
        <div class="container">
            <label>Cargo</label>
            <input type="text" name="txt_cargo" placeholder="Cargo..." pattern="[A-Za-záéíóúÁÉÍÓÚñÑ]+" title="Solo se permiten letras" required>
            <p></p>
        </div>
        <div class="container">
            <label>Direccion</label>
            <input type="text" name="txt_dir" placeholder="Crr,Cl,Cll..." pattern="[Crr Cl Cll 1234567897634019]+" title="Solo se permiten direcciones" required>
            <p></p>
        </div>
        <div class="container">
            <label>Salario</label>
            <input type="text" name="txt_sal" placeholder="$..." pattern="[1234567897634019.,;]+" title="Solo se permiten numeros" required>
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
        <button>Subir empleado</button>
    </form>
    <br>
    <section class="section-content">
        <h1>Buscar empleado</h1>
        <div class="search-container">
                    <form method="GET" action="index_empleado.php">
                        <input type="text" name="search" id="search" placeholder="Buscar por id..." class="search-bar">
                        <button type="submit" class="btn3">Buscar</button>
                        <a href="index_empleado.php" class="btn4">Mostrar Todos</a>
                    </form>
                </div>
        <div class="section-txt">
            
        <div class="table-content">
    <table>
        <tr>
            <thead>
            <td>Identificacion</td>
            <td>Nombre</td>
            <td>Telefono</td>
            <td>Email</td>
            <td>Fecha nacimiento</td>
            <td>Fecha de entrada</td>
            <td>Rh</td>
            <td>Cargo</td>
            <td>Direccion</td>
            <td>Salario</td>
            <td>Estado</td>
            <td>Actualizar</td>
            <td>Eliminar</td>
            </thead>
        </tr>





        <?php
        $obj= new EMPLEADO();
   
        
        foreach($datos as $key)
        {
        ?>
        <tr>
            <tbody>
            <td><?php echo $key['Id_empleado']; ?></td>
            <td><?php echo $key['Nom_emple']; ?></td>
            <td><?php echo $key['Telefono_empleado']; ?></td>
            <td><?php echo $key['Email_empleado']; ?></td>        
            <td><?php echo $key['Fecha_naci_empleado']; ?></td>
            <td><?php echo $key['Fecha_entra_empleado']; ?></td>
            <td><?php echo $key['Rh_empleado']; ?></td>
            <td><?php echo $key['Cargo_empleado']; ?></td>
            <td><?php echo $key['Direccion_empleado']; ?></td>
            <td><?php echo $key['Salario_empleado']; ?></td>
            <td><?php echo $key['ESTADO_EMPLEADO']; ?></td>
            <td>
                <a href="editar_empleado.php?Id_empleado=<?php echo $key['Id_empleado']; ?>"class="actualizar">
                    Actualizar</a>
            </td>
            <td>
                <a href="PROCESOS/Eliminarempleado.php?Id_empleado=<?php echo $key['Id_empleado']; ?>"class="eliminar">
                    Eliminar</a>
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