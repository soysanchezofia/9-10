<?php
require_once "../CONEXION.php";
require_once "CLASE_DETALLE_FACTURA.php";

if (isset($_GET['search'])) {
    $search = $_GET['search'];

    $obj=new DETALLE_FACTURA();
    $datos=$obj->ConsultarDetalleFactuPorID($search); 
} else {

    $obj=new DETALLE_FACTURA();
    $datos = $obj->Consultar_detalle_factura(); 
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
    <title>Formulario Detalle Factura</title>
</head>
<body>
    <form action="PROCESOS/Insertar.php" method="post">

        <div class="container">
            <label>Identificacion</label>
            <input type="text" name="txtid" placeholder="Cedula"  pattern="[1234567897634019.,;]+" title="Solo se permiten numeros" required>
            <p></p>
        </div>
        <div class="container">
            <label>Cantidad detalle</label>
            <input type="text" name="txtcant" placeholder="1,2,3...100"  pattern="[1234567897634019.,;]+" title="Solo se permiten numeros" required>
            <p></p>
        </div>

        <div class="container">
            <label>Identificacion factura</label>
            <select name="txtidfkfa"  >
                    <option value="10">10</option>
                    <option value="20">20</option>
                    <option value="30">30</option>
        </select>
        </div>

        <div class="container">
    <label>Identificacion producto</label>
        <select name="txtidfkpro"  >
                    <option value="1">1-Aguila</option>
                    <option value="20">20-poker</option>
                    <option value="30">30-Club colombia</option>           
                    <option value="40">40-Corona</option>              
                    <option value="50">50-Coronita</option>
                    <option value="60">60-Gaseosa manzana</option>              
                    <option value="70">70-Cocacola</option>

        </select>
    </div>
       
        <button>Subir</button>
    </form>
    <br>
    <section class="section-content">
        <h1>Detalle factura</h1>
        <div class="search-container">
                    <form method="GET" action="CONSULTAR_DETALLE_FACTURA.php">
                        <input type="text" name="search" id="search" placeholder="Buscar por id..." class="search-bar">
                        <button type="submit" class="btn3">Buscar</button>
                        <a href="CONSULTAR_DETALLE_FACTURA.php" class="btn4">Mostrar Todos</a>
                    </form>
                </div>
    <div class="section-txt">
    <div class="table-content">
    <table>
        <tr>
            <thead>
            <td>Identificacion</td>
            <td>Cantidad detalle</td>
            <td>Identificacion factura</td>
            <td>Identificacion producto</td>
            <td>Actualizar</td>
            <td>Eliminar</td>
            </thead>
        </tr>
        <?php
        $obj= new DETALLE_FACTURA();
        
        foreach($datos as $key)
        {
        ?>
        <tr>
            <tbody>
            <td><?php echo $key['Id_detalle']; ?></td>
            <td><?php echo $key['Cant_detalle']; ?></td>
            <td><?php echo $key['Id_factura_fk_detalle']; ?></td>
            <td><?php echo $key['Id_producto_fk_detalle']; ?></td>
            <td>
                <a href="editar_detalle_factura.php?Id_detalle=<?php echo $key['Id_detalle']; ?>"class="actualizar">Actualizar</a>
            </td>
            <td>
                <a href="PROCESOS/Eliminar.php?Id_detalle=<?php echo $key['Id_detalle']; ?>"class="eliminar">Eliminar</a>
            </td>
            </tbody>
        </tr>
        <?php
        }
        ?>
    </table>
    </div>
    </section>
</body>
</html>