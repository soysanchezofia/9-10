<?php
require_once "../CONEXION.php";
require_once "CLASE_VENTA.php";

if (isset($_GET['search'])) {
    $search = $_GET['search'];

    $obj=new VENTA();
    $datos=$obj->ConsultarVentaPorID($search); 
} else {

    $obj=new VENTA();
    $datos = $obj->Consultar_venta(); 
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <a href="../Centro_de_control/index.html" id="a2">
    <img src="Imagenes/Logo_Negocio_9-10.png" alt="Negocio 9-10" width="150" height="100">
    </a>
<link rel="stylesheet" type="text/css" href="css/style_venta.css">
	<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Formulario venta</title>
</head>

<body>

    <form action="PROCESOS/Insertar.php" method="post">

        <div class="container">
            <label>Identificacion</label>
            <input type="text" name="txtid">
            <p></p>
        </div>
        
        <div class="container">
            <label>Precio</label>
            <input type="text" name="txtpre">
            <p></p>
        </div>
        
        <div class="container">
            <label>Total</label>
            <input type="text" name="txttot">
            <p></p>
        </div>
        
        <div class="container">
        <label>Identificacion empleado</label>
        <select name="txtidfkk"  >
                    <option value="1">1-Secretaria</option>
                    <option value="10134">10134-Vendedor</option>
                    <option value="23897">23897-Gerente</option>
        </select>
        </div>

         <div class="container">
            <label>Identificacion factura</label>
            <select name="txtidfkfa"  >
                    <option value="1">1</option>
                    <option value="1243">1243</option>
                    <option value="2234">2234</option>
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
       
        <button>Subir venta</button>
    </form>
    <br>
    <section class="section-content">
        <h1>Buscar venta</h1>
        <div class="search-container">
                    <form method="GET" action="index_venta.php">
                        <input type="text" name="search" id="search" placeholder="Buscar por id..." class="search-bar">
                        <button type="submit" class="btn3">Buscar</button>
                        <a href="index_venta.php" class="btn4">Mostrar Todos</a>
                    </form>
                </div>
        <div class="section-txt">
    <div class="table-content">
    <table>
        <tr>
            <thead>
            <td>Identificacion</td>
            <td>Precio</td>
            <td>Total</td>
            <td>Identificacion empleado</td>
            <td>Identificacion factura</td>
            <td>Estado</td>
            <td>Actualizar</td>
            <td>Eliminar</td>
            </thead>
        </tr>
        <?php
        $obj= new VENTA();
        
        foreach($datos as $key)
        {
        ?>
        <tr>
            <tbody>
            <td><?php echo $key['Id_venta']; ?></td>
            <td><?php echo $key['Precio_venta']; ?></td>
            <td><?php echo $key['Total_venta']; ?></td>
            <td><?php echo $key['Id_empleado_fk_venta']; ?></td>
            <td><?php echo $key['Id_factura_fk_venta']; ?></td>
            <td><?php echo $key['ESTADO_VENTA']; ?></td>
            <td>
                <a href="editar_venta.php?Id_venta=<?php echo $key['Id_venta']; ?>"class="Actualizar">Actualizar</a>
            </td>
            <td>
                <a href="PROCESOS/Eliminar.php?Id_venta=<?php echo $key['Id_venta']; ?>"class="Eliminar">Eliminar</a>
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
</html>