<?php
    require_once "../CONEXION.php";
    require_once "CLASE_ENTRADA_PRODUCTO.php";

    if (isset($_GET['search'])) {
        $search = $_GET['search'];
    
        $obj=new ENTRADA_PRODUCTO();
        $datos=$obj->ConsultarEntradaProPorID($search); 
    } else {
    
        $obj=new ENTRADA_PRODUCTO();
        $datos = $obj->Consultar_entrada_producto(); 
    }
?>


<html lang="en">
<head>
    <a href="../Centro_de_control/index.html" id="a2">
    <img src="Imagenes/Logo_Negocio_9-10.png" alt="Negocio 9-10" width="150" height="100">
    </a>
    <link rel="stylesheet" type="text/css" href="css/style.css">
	<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Formulario entrada producto</title>
</head>
<body>

<form action="PROCESOS/Insertar.php" method="post">
    <div class="container">
           <label>Identificacion</label>
           <input required type="Text" name="txtid" placeholder="Cedula"  pattern="[1234567897634019.,;]+" title="Solo se permiten numeros" required>
           <p></p>
    </div class="container">

        <label>Fecha entrada </label>
        <input require type="date" name="txtfechaentra" placeholder="Fecha" required>
        <p></p>
    </div>

    <div class="container">
        <label>Cantidad entrada</label>
        <input requiered type="Text" name="txtcant" placeholder="1,2,3..."  pattern="[1234567897634019.,;]+" title="Solo se permiten numeros" required>
        <p></p>
    </div>

    <div class="container">
        <label>Valor</label>
        <input requiere type="Text" name="txtvalor" placeholder="$"  pattern="[1234567897634019.,;]+" title="Solo se permiten numeros" required>
        <p></p>
    </div> 
    
    <div class="container">
        <label>Subtotal</label>
        <input requiere type="Text" name="txtsub" placeholder="$"  pattern="[1234567897634019.,;]+" title="Solo se permiten numeros" required>
        <p></p>
    </div>

    <div class="container">
        <label>Identificacion empleado</label>
        <select name="txtidfk"  >
                    <option value="1013">1013-Secretaria</option>
                    <option value="2898">2898-Administrador del sistema</option>
                    <option value="11141">11141-Cajero</option>
        </select>
    </div>

    <div class="container">
    <label>Identificacion producto</label>
        <select name="txtidfkk"  >
                    <option value="10">10-Aguila</option>
                    <option value="20">20-poker</option>
                    <option value="30">30-Club colombia</option>           
                    <option value="40">40-Corona</option>              
                    <option value="50">50-Coronita</option>
                    <option value="60">40-Gaseosa manzana</option>              
                    <option value="70">50-Cocacola</option>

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



    <button> Insertar</button>
</form>

<br><br>

<section class="section-content">
        <h1>Entrada producto</h1>
        <div class="search-container">
                    <form method="GET" action="CONSULTAR_ENTRADA_PRODUCTO.php">
                        <input type="text" name="search" id="search" placeholder="Buscar por id..." class="search-bar">
                        <button type="submit" class="btn3">Buscar</button>
                        <a href="CONSULTAR_ENTRADA_PRODUCTO.php" class="btn4">Mostrar Todos</a>
                    </form>
                </div>
        <div class="section-txt">
        <div class="table-content">

<table>
    <tr>
        <thead>
         <td>IDENTIFICACION ENTRADA</td>
         <td>FECHA DE ENTRADA</td>
         <td>CANTIDAD ENTRADA</td>
         <td>VALOR</td>
         <td>SUBTOTAL</td>
         <td>IDENTIFICACION EMPLEADO</td>
         <td>IDENTIFICACION PRODUCTO</td>
         <td>ESTADO</td>
         <td>ACTUALIZAR</td>
         <td>ELIMINAR</td>
</thead>
    </tr>
<?php
    $obj= new ENTRADA_PRODUCTO(); 
   

    foreach($datos as $key)
    {
?>
    <tr>
        <td><?php echo $key['Id_entrada']; ?></td>
        <td><?php echo $key['Fecha_entrada']; ?></td>
        <td><?php echo $key['cantidad_entrada']; ?></td>
        <td><?php echo $key['valor_entrada']; ?></td>
        <td><?php echo $key['subtotal']; ?></td>
        <td><?php echo $key['Id_empleado_fk_entra']; ?></td>
        <td><?php echo $key['Id_producto_fk_entra']; ?></td>
        <td><?php echo $key['ESTADO_ENTRADA_PRODUCTO']; ?></td>
        <td>
            <a href="editar_entrada_producto.php?Id_entrada=<?php echo $key['Id_entrada'] ?>">
                ACTUALIZAR
            </a>
    </td>
    <td>
        <a href="PROCESOS/Eliminar.php?Id_entrada=<?php echo $key['Id_entrada'] ?>">
            ELIMINAR
        </a>
    </td>
    </tr>
<?php 
    }
    ?>
    </table>
    </section>
</body>
</html>