<?php
    require_once "../CONEXION.php";
    require_once "CLASE_PROVEEDOR.php";

    if (isset($_GET['search'])) {
        $search = $_GET['search'];
    
        $obj=new PROVEEDOR();
        $datos=$obj->ConsultarProveedoroPorID($search); 
    } else {
    
        $obj=new PROVEEDOR();
        $datos = $obj->Consultar_proveedor(); 
    }

    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
    <a href="../Centro_de_control/index.html" id="a2">
    <img src="Imagenes/Logo_Negocio_9-10.png" alt="Negocio 9-10" width="150" height="100">
    </a>
    <link rel="stylesheet" type="text/css" href="css/style_proveedor.css">
        <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
        <title>Formulario Proveedor</title>
    </head>
<body>

<form action="PROCESOS/Insertar.php" method="post">
    <div class="container">
           <label>Identificador</label>
           <input required type="Text" name="txtid" 
           placeholder="Cedula"  pattern="[1234567897634019]+" title="Solo se permiten numeros" required>
           <p></p>
    </div>
    <div class="container">
        <label>Empresa</label>
        <input required type="Text" name="txtemp" 
        placeholder="Nombre de la Empresa..." pattern="[A-Za-záéíóúÁÉÍÓÚñÑ ]+" title="Solo se permiten letras" required>
        <p></p>
    </div>
    <div class="container">
            <label>Telefono</label>
            <input type="numeric" name="txt_tel"
            placeholder="312..."  pattern="[1234567897634019.,;]+" title="Solo se permiten numeros" required>
            <p></p>
        </div>
        <div class="container">
            <label>Email</label>
            <input type="text" name="txt_ema" 
            placeholder="Email@gmail.com..." pattern="[A-Za-záéíóúÁÉÍÓÚñÑ @ . com 1234567897634019 -]+" title="Solo se permiten correos@" required>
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
     </div>


    <button>Subir Proveedor</button>

    </form>
    <br>

    <section class="section-content">
        <h1>Proveedor</h1>
        <div class="search-container">
                    <form method="GET" action="index_proveedor.php">
                        <input type="text" name="search" id="search" placeholder="Buscar por id..." class="search-bar">
                        <button type="submit" class="btn3">Buscar</button>
                        <a href="index_proveedor.php" class="btn4">Mostrar Todos</a>
                    </form>
                </div>
        <div class="section-txt">
    <div class="table-content">
    <table>
        <tr>
        <thead>
         <td>Identificador</td>
         <td>Empresa</td>
         <td>Telefono</td>
         <td>Email</td>
         <td>Identificador empleado</td>
         <td>Identificador producto</td>
         <td>Estado</td>
         <td>ACTUALIZAR</td>
         <td>ELIMINAR</td>
        </thead>
    </tr>
<?php
    $obj= new PROVEEDOR(); 

    foreach($datos as $key)
    {
?>
    <tr>
        <td><?php echo $key['Id_proveedor']; ?></td>
        <td><?php echo $key['Empresa_proveedor']; ?></td>
        <td><?php echo $key['Telefono_proveedor']; ?></td>
        <td><?php echo $key['Email_proveedor']; ?></td>
        <td><?php echo $key['id_empleado_fk_proveedor']; ?></td>
        <td><?php echo $key['id_producto_fk_proveedor']; ?></td>
        <td><?php echo $key['ESTADO_PROVEEDOR']; ?></td>
        <td>
            <a href="editar_proveedor.php?Id_proveedor=<?php echo $key['Id_proveedor'] ?>"class="actualizar">
                ACTUALIZAR
            </a>
    </td>
    <td>
        <a href="PROCESOS/Eliminar.php?Id_proveedor=<?php echo $key['Id_proveedor'] ?>"class="eliminar">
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

<a href="../Centro_de_control/index.html">Inicio</a>


</html>