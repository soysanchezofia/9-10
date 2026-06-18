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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scele=1.0">
    <title>PRODUCTO</title>
    <a href="../Centro_de_control/index.html" id="a2">
    <img src="Imagenes/Logo_Negocio_9-10.png" alt="Negocio 9-10" width="150" height="100">
    </a>
<link rel="stylesheet" type="text/css" href="css/style.css">
	<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Formulario Producto</title>
</head>
<body>
    <form action="PROCESOS/Insertar.php" method="post">

        <div class="container">
            <label>Identificacion</label>
            <input type="text" name="txt_id" placeholder="Cedula"  pattern="[1234567897634019.,;]+" title="Solo se permiten numeros" required>
            <p></p>
        </div>
        <div class="container">
            <label>Precio</label>
            <input type="text" name="txt_Pre" placeholder="$"  pattern="[1234567897634019.,;]+" title="Solo se permiten numeros" required>
            <p></p>
        </div>
        <div class="container">
            <label>Nombre</label>
            <input type="text" name="txt_nom" placeholder="Nombre de la producto..." pattern="[A-Za-záéíóúÁÉÍÓÚñÑ -]+" title="Solo se permiten letras" required>
            <p></p>
        </div>
        <div class="container">
            <label>Cantidad existente</label>
            <input type="text" name="txt_cant" placeholder="1,2,3...100"  pattern="[1234567897634019.,;]+" title="Solo se permiten numeros" required>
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
        <button>Subir producto</button>
    </form>
    <br>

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
        $obj= new PRODUCTO();
        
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
</body>
</html>