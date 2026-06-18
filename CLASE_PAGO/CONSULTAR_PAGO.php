<?php
require_once "../CONEXION.php";
require_once "CLASE_PAGO.php";

if (isset($_GET['search'])) {
    $search = $_GET['search'];

    $obj=new PAGO();
    $datos=$obj->ConsultarPagoPorID($search); 
} else {

    $obj=new PAGO();
    $datos = $obj->Consultar_pago(); 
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
               <a href="../Centro_de_control/inicio.html">
                   INICIO</a>
           </span>
       </div>

           <div>
               <span>
                   <a href="../CLASE_EMPLEADO/CONSULTAR_EMPLEADO.php">
                       EMPLEADO</a>
               </span>
           </div>

           <div >
               <span>
                   <a href="../CLASE_CLIENTE/CONSULTAR_CLIENTE.php">
                       CLIENTE</a>
               </span>
           </div>
         
           <div>
               <span>
                   <a href="../CLASE_PROVEEDOR/CONSULTAR_PROVEEDOR.php">
                       PROVEEDOR</a>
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
   </aside>
    
    <section class="section-content">
        <h1>Pago</h1>
        <div class="search-container">
                    <form method="GET" action="CONSULTAR_PAGO.php">
                        <input type="text" name="search" id="search" placeholder="Buscar por id..." class="search-bar">
                        <button type="submit" class="btn3">Buscar</button>
                        <a href="CONSULTAR_PAGO.php" class="btn4">Mostrar Todos</a>
                    </form>
                </div>
        <div class="section-txt">
        <div class="table-content">

        <table>
    <tr>
    <thead>
         <td>ID</td>
         <td>TIPO</td>
         <td>FECHA </td>
         <td>TOTAL</td>
         <td>IDENTIFICADOR EMPLEADO</td>
         <td>ACTUALIZAR</td>
         <td>ELIMINAR</td>
    </thead>
</tr>
<?php
 

    foreach($datos as $key)
    {
?>
    <tr>
        <td><?php echo $key['Id_pago']; ?></td>
        <td><?php echo $key['Tipo_pago']; ?></td>
        <td><?php echo $key['Fecha_pago']; ?></td>
        <td><?php echo $key['Total_pago']; ?></td>
        <td><?php echo $key['Id_empleado_fk_pago']; ?></td>
        <td>
            <a href="editar_pago.php?Id_pago=<?php echo $key['Id_pago'] ?>">
                ACTUALIZAR
            </a>
    </td>
    <td>
        <a href="PROCESOS/Eliminar.php?Id_pago=<?php echo $key['Id_pago'] ?>">
            ELIMINAR
        </a>
    </td>
    </tr>
        <?php
        }
        ?>
        </table>
        </div>
        </div>
    </section>
        <div class="opciones">
            <a href="index_pago.php" class="btni">Insertar</a>
        </div>
        <script src="css/main.js"></script>
    </body>
</html>