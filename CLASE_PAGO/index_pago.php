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


<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scele=1.0">
    <title>PAGO</title>
    <a href="../Centro_de_control/index.html" id="a2">
    <img src="Imagenes/Logo_Negocio_9-10.png" alt="Negocio 9-10" width="150" height="100">
    </a>
    <link rel="stylesheet" type="text/css" href="css/style_pago.css">
	<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    
<form action="PROCESOS/Insertar.php" method="post">
    <div>
           <label>Id</label>
           <input required type="Text" name="txtid">
           <p></p>
    </div>

    <div>
        <label>Tipo</label>
        <input required type="Text" name="txttipo">
        <p></p>
    </div>

    <div>
        <label>Fecha</label>
        <input required type="date" name="txtfecha">
        <p></p>
    </div>

    <div>
        <label>Total</label>
        <input requiered type="Text" name="txttotal">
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
    <button> Insertar</button>
</form>

<br><br>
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
    $obj= new PAGO(); 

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
            <a href="editar_pago.php?Id_pago=<?php echo $key['Id_pago'] ?>"class="actualizar">
                ACTUALIZAR
            </a>
    </td>
    <td>
        <a href="PROCESOS/Eliminar.php?Id_pago=<?php echo $key['Id_pago'] ?>"class="eliminar">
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