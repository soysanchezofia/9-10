<?php
require_once "../CONEXION.php";
require_once "CLASE_PRODUCTO.php";

if (isset($_GET['search'])) {
    $search = $_GET['search'];

    $obj=new PRODUCTO();
    $datos=$obj->ConsultarProductoPorID($search); 
} else {

    $obj=new PRODUCTO();
    $datos = $obj->Consultar_producto(); 
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta</title>
    <link rel="stylesheet" href="css/main.css">
</head>
<body>
<nav>
        <span id="open-close"><i class='bx bx-menu'></i></span>
        <span class="logo">Negocio 9-10</span>
        <a href="../Centro_de_control/index.html" id="a2">
            <img src="../Centro_de_control/Logo_Negocio_9-10.png" alt="">    
        </a>
    </nav>
    <aside id="aside">
   
    <div class="container-svg">

        <div>
            <span>
                <a href="inicio.html">INICIO</a>
            </span>
        </div>

            <div>
                <span>
                    <a href="../CLASE_EMPLEADO/CONSULTAR_EMPLEADO.php">EMPLEADO</a>
                </span>
            </div>

            <div >
                <span>
                    <a href="../CLASE_CLIENTE/CONSULTAR_CLIENTE.php">CLIENTE</a>
                </span>
            </div>
          
            <div>
                <span>
                    <a href="../CLASE_PROVEEDOR/CONSULTAR_PROVEEDOR.php">PROVEEDOR</a>
                </span>
            </div> 

            <div>
                <span>
                    <a href="../CLASE_FACTURA/CONSULTAR_FACTURA.php">FACTURA</a>
                </span>
            </div> 

            <div>
                <span>
                    <a href="../CLASE_DETALLE_FACTURA/CONSULTAR_DETALLE_FACTURA.php">DETALLE FACTURA</a>
                </span>
            </div> 

            <div>
                <span>
                    <a href="../CLASE_VENTA/CONSULTAR_VENTA.php">VENTA</a>
                </span>
            </div> 

            
            <div>
                <span>
                    <a href="../CLASE_PAGO/CONSULTAR_PAGO.php">PAGO</a>
                </span>
            </div> 

            
            <div>
                <span>
                    <a href="../CLASE_PRODUCTO/CONSULTAR_PRODUCTO.php">PRODUCTO</a>
                </span>
            </div> 

            
            <div>
                <span>
                    <a href="../CLASE_ENTRADA_PRODUCTO/CONSULTAR_ENTRADA_PRODUCTO.php">ENTRA PRODUCTO</a>
                </span>
            </div> 

            <div>
                <span>
                    <a href="../CLASE_USUARIO/CONSULTAR_USUARIO.php">USUARIO</a>
                </span>
            </div> 
    </aside>

    
    <section class="section-content">
        <h1>Producto</h1>
        <div class="search-container">
                    <form method="GET" action="CONSULTAR_PRODUCTO.php">
                        <input type="text" name="search" id="search" placeholder="Buscar por id..." class="search-bar">
                        <button type="submit" class="btn3">Buscar</button>
                        <a href="CONSULTAR_PRODUCTO.php" class="btn4">Mostrar Todos</a>
                    </form>
                </div>
        <div class="section-txt">
        <div class="table-content">

        <table>
        <tr>
            <thead>
            <td>Identificacion</td>
            <td>Precio</td>
            <td>Nombre</td>
            <td>Cantidad Existente</td>
            <td>Identificacion Empleado</td>
            <td>Estado</td>
            <td>Actualizar</td>
            <td>Eliminar</td>
            </thead>
        </tr>
        <?php
       
        
        foreach($datos as $key)
        {
        ?>
        <tr>
            <tbody>
            <td><?php echo $key['Id_producto']; ?></td>
            <td><?php echo $key['precio_producto']; ?></td>
            <td><?php echo $key['Nom_producto']; ?></td>
            <td><?php echo $key['cantidad_existente_producto']; ?></td>
            <td><?php echo $key['id_empleado_fk_producto']; ?></td>
            <td><?php echo $key['ESTADO_PRODUCTO']; ?></td>


            <td>
                <a href="editar_producto.php?Id_producto=<?php echo $key['Id_producto']; ?>"class="actualizar">Actualizar</a>
            </td>
            <td>
                <a href="PROCESOS/Eliminar.php?Id_producto=<?php echo $key['Id_producto']; ?>"class="eliminar">Eliminar</a>
            </td>
            </tbody>
        </tr>
        <?php
        }
        ?>
        </table>
        </div>
        </div>
    </section>
        <div class="opciones">
            <a href="index_producto.php" class="btni">Insertar</a>
        </div>
        <script src="css/main.js"></script>
    </body>
</html>