<?php
    require_once "../CONEXION.php";
    require_once "CLASE_FACTURA.php";

    if (isset($_GET['search'])) {
        $search = $_GET['search'];
    
        $obj=new FACTURA();
        $datos=$obj->ConsultarFacturaPorID($search); 
    } else {
    
        $obj=new FACTURA();
        $datos = $obj->Consultar_factura(); 
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <a href="../Centro_de_control/index.html" id="a2">
    <img src="Imagenes/Logo_Negocio_9-10.png" alt="Negocio 9-10" width="150" height="100">
    </a>
<link rel="stylesheet" type="text/css" href="css/style.css">
	<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Formulario Factura</title>
</head>
<body>

<form action="PROCESOS/Insertar.php" method="post">
    <div class="container">
           <label>Identificacion</label>
           <input required type="Text" name="txtid" placeholder="Cedula"  pattern="[1234567897634019.,;]+" title="Solo se permiten numeros" required>
           <p></p>
    </div>
    <div class="container">
        <label>Direccion</label>
        <input required type="Text" name="txtdir" placeholder="Crr,Cl,Cll..." pattern="[Crr Cl Cll 1234567897634019]+" title="Solo se permiten direcciones" required>
        <p></p>
    </div>

    <div class="container">
            <label>Fecha</label>
            <input type="date" name="txtfecha" placeholder="Fecha" required>
            <p></p>
        </div>

        <div class="container">
        <label>Subtotal</label>
        <input requiered type="Text" name="txtsub" placeholder="$"  pattern="[1234567897634019.,;]+" title="Solo se permiten numeros" required>
        <p></p>
    </div>

    <div class="container">
        <label>Iva</label>
        <input requiered type="Text" name="txtiva" placeholder="$"  pattern="[1234567897634019.,;]+" title="Solo se permiten numeros" required>
        <p></p>
    </div>
    </div>
    <div class="container">
        <label>Total</label>
        <input require type="Text" name="txttotal" placeholder="$"  pattern="[1234567897634019.,;]+" title="Solo se permiten numeros" required>
        <p></p>
    </div>

    <div class="container">
        <label>Identificacion empleado</label>
        <select name="txtidfkemple">
                    <option value="1013">1013-Secretaria</option>
                    <option value="2898">2898-Administrador del sistema</option>
                    <option value="11141">11141-Cajero</option>
        </select>
        </div>

    <div class="container">
        <label>Identificacion cliente</label>
        <select name="txtidfkcli">
                    <option value="101">101-Gonzalo Cuellar	</option>
                    <option value="123">123-Nicoll perea</option>
                    <option value="2234">2234-Juan Quiroga</option>
        </select>
        </div>
        
        <p></p>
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

    <div class="container">
            <label>Estado</label>
            <select name="txtesta">
            <option value="ACTIVE">Activo</option>
            <option value="INACTIVE">Inactivo</option>
        </select>
            <p></p>
    </div>
    <button>Insertar</button>
</form>
     

    <section class="section-content">
        <h1>Factura</h1>
        <div class="search-container">
                    <form method="GET" action="index_factura.php">
                        <input type="text" name="search" id="search" placeholder="Buscar por id..." class="search-bar">
                        <button type="submit" class="btn3">Buscar</button>
                        <a href="index_factura.php" class="btn4">Mostrar Todos</a>
                    </form>
                </div>
    <div class="section-txt">
    <div class="table-content">
    <table>
     <tr>
        <thead>
         <td>ID</td>
         <td>DIRECCION</td>
         <td>FECHA</td>
         <td>SUBTOTAL</td>
         <td>IVA</td>
         <td>TOTAL</td>
         <td>ID EMPLEADO</td>
         <td>ID CLIENTE</td>
         <td>ID PRODUCTO</td>
         <td>ESTADO</td>
         <td>ACTUALIZAR</td>
         <td>ELIMINAR</td>
        </thead>
    </tr>
<?php
    $obj= new FACTURA(); 

    foreach($datos as $key)
    {
    ?>
    <tr>
        <tbody>
        <td><?php echo $key['Id_factura']; ?></td>
        <td><?php echo $key['Dir_factura']; ?></td>
        <td><?php echo $key['Fecha_factura']; ?></td>
        <td><?php echo $key['subtotal']; ?></td>
        <td><?php echo $key['Iva_factura']; ?></td>  
        <td><?php echo $key['Total_factura']; ?></td>
        <td><?php echo $key['Id_emple_fk_factura']; ?></td>
        <td><?php echo $key['Id_cliente_fk_factura']; ?></td>
        <td><?php echo $key['Id_prod_fk_factura']; ?></td>
        <td><?php echo $key['ESTADO_FACTURA']; ?></td>
        <td>
            <a href="editar_factura.php?Id_factura=<?php echo $key['Id_factura'] ?>"class="actualizar">
                ACTUALIZAR
            </a>
    </td>
    <td>
        <a href="PROCESOS/Eliminar.php?Id_factura=<?php echo $key['Id_factura'] ?>"class="eliminar">
            ELIMINAR
        </a>
    </td>
    </tbody>
    </tr>
 
<br>
<?php 
    }
    ?>
    </table>
</section>
</body>
</html>